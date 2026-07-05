<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260705182126 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE post ADD archive_by ENUM(\'ROLE_USER\', \'ROLE_ADMIN\', \'ROLE_AUTHOR\', \'ROLE_MODERATOR\') NOT NULL, CHANGE status status ENUM(\'1\', \'2\', \'3\') NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE post DROP archive_by, CHANGE status status ENUM(\'1\', \'2\') NOT NULL');
    }
}
