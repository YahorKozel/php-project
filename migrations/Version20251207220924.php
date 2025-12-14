<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251207220924 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE kat (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, naz VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE lok (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, naz VARCHAR(255) NOT NULL)');
        $this->addSql('CREATE TABLE sprzet (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, naz VARCHAR(255) NOT NULL, ser VARCHAR(50) NOT NULL, cen NUMERIC(10, 2) NOT NULL, stat VARCHAR(255) NOT NULL, updated_at DATETIME DEFAULT NULL, kat_id INTEGER NOT NULL, lok_id INTEGER DEFAULT NULL, CONSTRAINT FK_12149155AFE2B2E FOREIGN KEY (kat_id) REFERENCES kat (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_12149155A0B1E23E FOREIGN KEY (lok_id) REFERENCES lok (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_12149155F7780E9 ON sprzet (ser)');
        $this->addSql('CREATE INDEX IDX_12149155AFE2B2E ON sprzet (kat_id)');
        $this->addSql('CREATE INDEX IDX_12149155A0B1E23E ON sprzet (lok_id)');
        $this->addSql('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL, display_name VARCHAR(100) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1483A5E9E7927C74 ON users (email)');
        $this->addSql('CREATE TABLE messenger_messages (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, body CLOB NOT NULL, headers CLOB NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL)');
        $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0 ON messenger_messages (queue_name)');
        $this->addSql('CREATE INDEX IDX_75EA56E0E3BD61CE ON messenger_messages (available_at)');
        $this->addSql('CREATE INDEX IDX_75EA56E016BA31DB ON messenger_messages (delivered_at)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE kat');
        $this->addSql('DROP TABLE lok');
        $this->addSql('DROP TABLE sprzet');
        $this->addSql('DROP TABLE users');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
