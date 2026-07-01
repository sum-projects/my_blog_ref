<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260701175826 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE post_star (id BINARY(16) NOT NULL, star DOUBLE PRECISION NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, post_id BINARY(16) DEFAULT NULL, author_id BINARY(16) DEFAULT NULL, INDEX IDX_8E3D1F4B89032C (post_id), INDEX IDX_8E3D1FF675F31B (author_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE post_star ADD CONSTRAINT FK_8E3D1F4B89032C FOREIGN KEY (post_id) REFERENCES post (id)');
        $this->addSql('ALTER TABLE post_star ADD CONSTRAINT FK_8E3D1FF675F31B FOREIGN KEY (author_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE post_star DROP FOREIGN KEY FK_8E3D1F4B89032C');
        $this->addSql('ALTER TABLE post_star DROP FOREIGN KEY FK_8E3D1FF675F31B');
        $this->addSql('DROP TABLE post_star');
    }
}
