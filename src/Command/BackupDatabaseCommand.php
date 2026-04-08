<?php

namespace App\Command;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Dotenv\Dotenv;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Process\Process;

#[AsCommand(name: 'app:backup:database', description: 'Exporte la base MySQL du CMS dans var/backups')]
class BackupDatabaseCommand extends Command
{
    public function __construct(
        #[Autowire('%kernel.project_dir%')]
        private readonly string $projectDir,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $databaseUrl = $_SERVER['DATABASE_URL'] ?? $_ENV['DATABASE_URL'] ?? $this->loadDatabaseUrlFromEnv();

        if (!$databaseUrl) {
            $io->error('DATABASE_URL est introuvable.');

            return Command::FAILURE;
        }

        $parts = parse_url($databaseUrl);
        if (!isset($parts['scheme']) || !str_starts_with($parts['scheme'], 'mysql')) {
            $io->error('La commande de sauvegarde supporte actuellement les URL MySQL.');

            return Command::FAILURE;
        }

        $dumpBinary = $this->resolveMySqlDumpBinary();
        if (null === $dumpBinary) {
            $io->error('mysqldump est introuvable sur la machine.');

            return Command::FAILURE;
        }

        $database = ltrim($parts['path'] ?? '', '/');
        $host = $parts['host'] ?? '127.0.0.1';
        $port = (string) ($parts['port'] ?? 3306);
        $user = rawurldecode($parts['user'] ?? '');
        $password = rawurldecode($parts['pass'] ?? '');

        $filesystem = new Filesystem();
        $backupDirectory = $this->projectDir . '/var/backups';
        $filesystem->mkdir($backupDirectory);

        $filename = sprintf('%s/cms_backup_%s.sql', $backupDirectory, (new \DateTimeImmutable())->format('Ymd_His'));
        $process = new Process([
            $dumpBinary,
            '--host=' . $host,
            '--port=' . $port,
            '--user=' . $user,
            '--result-file=' . $filename,
            '--single-transaction',
            '--skip-comments',
            $database,
        ]);
        $process->setEnv(['MYSQL_PWD' => $password]);
        $process->setTimeout(null);
        $process->run();

        if (!$process->isSuccessful()) {
            $io->error(trim($process->getErrorOutput()) ?: 'La sauvegarde a echoue.');

            return Command::FAILURE;
        }

        $io->success(sprintf('Sauvegarde creee: %s', $filename));

        return Command::SUCCESS;
    }

    private function resolveMySqlDumpBinary(): ?string
    {
        $candidates = [
            '/Applications/MAMP/Library/bin/mysql80/bin/mysqldump',
            '/Applications/MAMP/Library/bin/mysql57/bin/mysqldump',
            'mysqldump',
        ];

        foreach ($candidates as $candidate) {
            if ('mysqldump' === $candidate) {
                $process = new Process(['which', 'mysqldump']);
                $process->run();
                if ($process->isSuccessful()) {
                    return trim($process->getOutput());
                }

                continue;
            }

            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    private function loadDatabaseUrlFromEnv(): ?string
    {
        $envFile = $this->projectDir . '/.env';
        if (!is_file($envFile)) {
            return null;
        }

        $dotenv = new Dotenv();
        $values = $dotenv->parse(file_get_contents($envFile) ?: '');

        return $values['DATABASE_URL'] ?? null;
    }
}
