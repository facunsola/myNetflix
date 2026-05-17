<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260103113220 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE pelicula (id INT AUTO_INCREMENT NOT NULL, titulo VARCHAR(100) NOT NULL, descripcion LONGTEXT NOT NULL, duracion_min INT NOT NULL, fecha_estreno DATE NOT NULL, pais VARCHAR(100) DEFAULT NULL, clasificacion_edad VARCHAR(50) DEFAULT NULL, portada_url VARCHAR(255) NOT NULL, audios JSON NOT NULL, subtitulos JSON DEFAULT NULL, generos JSON NOT NULL, ruta_archivo VARCHAR(255) NOT NULL, formato_video VARCHAR(20) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE suscripcion (id INT AUTO_INCREMENT NOT NULL, fecha_inicio DATE NOT NULL, fecha_fin DATE DEFAULT NULL, precio_mensual NUMERIC(5, 2) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE usuario (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(255) NOT NULL, password_hash VARCHAR(255) NOT NULL, nombre VARCHAR(100) NOT NULL, fecha_registro DATETIME NOT NULL, metodo_pago_enmascarado VARCHAR(100) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE visionado (id INT AUTO_INCREMENT NOT NULL, fecha DATETIME NOT NULL, terminada TINYINT(1) NOT NULL, marca_tiempo_min INT NOT NULL, valoracion INT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE pelicula');
        $this->addSql('DROP TABLE suscripcion');
        $this->addSql('DROP TABLE usuario');
        $this->addSql('DROP TABLE visionado');
    }
}
