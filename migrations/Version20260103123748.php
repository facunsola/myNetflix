<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260103123748 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE lista_reproduccion (id INT AUTO_INCREMENT NOT NULL, usuario_id INT NOT NULL, nombre VARCHAR(100) NOT NULL, descripcion VARCHAR(255) NOT NULL, fecha_creacion DATETIME NOT NULL, INDEX IDX_DF870A5ADB38439E (usuario_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE lista_reproduccion_pelicula (lista_reproduccion_id INT NOT NULL, pelicula_id INT NOT NULL, INDEX IDX_851998538E599080 (lista_reproduccion_id), INDEX IDX_8519985370713909 (pelicula_id), PRIMARY KEY(lista_reproduccion_id, pelicula_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE suscripcion_pelicula (suscripcion_id INT NOT NULL, pelicula_id INT NOT NULL, INDEX IDX_1D3B048F189E045D (suscripcion_id), INDEX IDX_1D3B048F70713909 (pelicula_id), PRIMARY KEY(suscripcion_id, pelicula_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE lista_reproduccion ADD CONSTRAINT FK_DF870A5ADB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id)');
        $this->addSql('ALTER TABLE lista_reproduccion_pelicula ADD CONSTRAINT FK_851998538E599080 FOREIGN KEY (lista_reproduccion_id) REFERENCES lista_reproduccion (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE lista_reproduccion_pelicula ADD CONSTRAINT FK_8519985370713909 FOREIGN KEY (pelicula_id) REFERENCES pelicula (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE suscripcion_pelicula ADD CONSTRAINT FK_1D3B048F189E045D FOREIGN KEY (suscripcion_id) REFERENCES suscripcion (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE suscripcion_pelicula ADD CONSTRAINT FK_1D3B048F70713909 FOREIGN KEY (pelicula_id) REFERENCES pelicula (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE usuario ADD suscripcion_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE usuario ADD CONSTRAINT FK_2265B05D189E045D FOREIGN KEY (suscripcion_id) REFERENCES suscripcion (id)');
        $this->addSql('CREATE INDEX IDX_2265B05D189E045D ON usuario (suscripcion_id)');
        $this->addSql('ALTER TABLE visionado ADD pelicula_id INT DEFAULT NULL, ADD lista_reproduccion_id INT DEFAULT NULL, ADD usuario_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE visionado ADD CONSTRAINT FK_D7D929470713909 FOREIGN KEY (pelicula_id) REFERENCES pelicula (id)');
        $this->addSql('ALTER TABLE visionado ADD CONSTRAINT FK_D7D92948E599080 FOREIGN KEY (lista_reproduccion_id) REFERENCES lista_reproduccion (id)');
        $this->addSql('ALTER TABLE visionado ADD CONSTRAINT FK_D7D9294DB38439E FOREIGN KEY (usuario_id) REFERENCES usuario (id)');
        $this->addSql('CREATE INDEX IDX_D7D929470713909 ON visionado (pelicula_id)');
        $this->addSql('CREATE INDEX IDX_D7D92948E599080 ON visionado (lista_reproduccion_id)');
        $this->addSql('CREATE INDEX IDX_D7D9294DB38439E ON visionado (usuario_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE visionado DROP FOREIGN KEY FK_D7D92948E599080');
        $this->addSql('ALTER TABLE lista_reproduccion DROP FOREIGN KEY FK_DF870A5ADB38439E');
        $this->addSql('ALTER TABLE lista_reproduccion_pelicula DROP FOREIGN KEY FK_851998538E599080');
        $this->addSql('ALTER TABLE lista_reproduccion_pelicula DROP FOREIGN KEY FK_8519985370713909');
        $this->addSql('ALTER TABLE suscripcion_pelicula DROP FOREIGN KEY FK_1D3B048F189E045D');
        $this->addSql('ALTER TABLE suscripcion_pelicula DROP FOREIGN KEY FK_1D3B048F70713909');
        $this->addSql('DROP TABLE lista_reproduccion');
        $this->addSql('DROP TABLE lista_reproduccion_pelicula');
        $this->addSql('DROP TABLE suscripcion_pelicula');
        $this->addSql('ALTER TABLE visionado DROP FOREIGN KEY FK_D7D929470713909');
        $this->addSql('ALTER TABLE visionado DROP FOREIGN KEY FK_D7D9294DB38439E');
        $this->addSql('DROP INDEX IDX_D7D929470713909 ON visionado');
        $this->addSql('DROP INDEX IDX_D7D92948E599080 ON visionado');
        $this->addSql('DROP INDEX IDX_D7D9294DB38439E ON visionado');
        $this->addSql('ALTER TABLE visionado DROP pelicula_id, DROP lista_reproduccion_id, DROP usuario_id');
        $this->addSql('ALTER TABLE usuario DROP FOREIGN KEY FK_2265B05D189E045D');
        $this->addSql('DROP INDEX IDX_2265B05D189E045D ON usuario');
        $this->addSql('ALTER TABLE usuario DROP suscripcion_id');
    }
}
