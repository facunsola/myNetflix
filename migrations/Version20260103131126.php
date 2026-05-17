<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260103131126 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE suscripcion ADD tipo_plan VARCHAR(255) NOT NULL, ADD estado VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE usuario ADD estado VARCHAR(255) NOT NULL, ADD metodo_pago_tipo VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE visionado ADD origen VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE visionado DROP origen');
        $this->addSql('ALTER TABLE suscripcion DROP tipo_plan, DROP estado');
        $this->addSql('ALTER TABLE usuario DROP estado, DROP metodo_pago_tipo');
    }
}
