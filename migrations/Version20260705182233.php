<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260705182233 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE post CHANGE archive_by archive_by ENUM(\'ROLE_USER\', \'ROLE_ADMIN\', \'ROLE_AUTHOR\', \'ROLE_MODERATOR\') DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE post CHANGE archive_by archive_by ENUM(\'ROLE_USER\', \'ROLE_ADMIN\', \'ROLE_AUTHOR\', \'ROLE_MODERATOR\') NOT NULL');
    }
}
