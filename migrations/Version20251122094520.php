<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251122094520 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE ahlem (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, gmail VARCHAR(255) NOT NULL, datenaissance DATE NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE contrat (id INT AUTO_INCREMENT NOT NULL, date_creation DATE NOT NULL, date_debut DATE NOT NULL, datefin DATE NOT NULL, montant INT NOT NULL, status VARCHAR(25) NOT NULL, type_contrat_id INT DEFAULT NULL, user_concerner_id INT DEFAULT NULL, admin_id INT DEFAULT NULL, INDEX IDX_60349993520D03A (type_contrat_id), INDEX IDX_6034999315DF6236 (user_concerner_id), INDEX IDX_60349993642B8210 (admin_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE dechet (id INT AUTO_INCREMENT NOT NULL, designation VARCHAR(255) NOT NULL, poids DOUBLE PRECISION NOT NULL, date_depot DATETIME NOT NULL, type_dechet_id INT DEFAULT NULL, point_recyclage_id INT DEFAULT NULL, user_depot_id INT DEFAULT NULL, transporteur_id INT DEFAULT NULL, INDEX IDX_53C0FC60B93D2352 (type_dechet_id), INDEX IDX_53C0FC606D483D9F (point_recyclage_id), INDEX IDX_53C0FC60659D30DE (user_depot_id), INDEX IDX_53C0FC6097C86FA4 (transporteur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE dechet_vendu (id INT AUTO_INCREMENT NOT NULL, quantite DOUBLE PRECISION NOT NULL, prix_unitaire DOUBLE PRECISION NOT NULL, sous_totale DOUBLE PRECISION NOT NULL, dechet_id INT DEFAULT NULL, vente_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_C840080CDFB6242 (dechet_id), INDEX IDX_C840080C7DC7170A (vente_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE point_recyclage (id INT AUTO_INCREMENT NOT NULL, nom_point VARCHAR(225) NOT NULL, adresse VARCHAR(255) NOT NULL, capacite_max DOUBLE PRECISION NOT NULL, capacite_actuelle DOUBLE PRECISION NOT NULL, statut VARCHAR(255) NOT NULL, responsable_id INT DEFAULT NULL, transporteur_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_6419B2FB53C59D72 (responsable_id), INDEX IDX_6419B2FB97C86FA4 (transporteur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE responsable_point (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, telephone VARCHAR(25) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE type_contrat (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, dureedefaut DATETIME NOT NULL, tarif_defaut INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE type_dechet (id INT AUTO_INCREMENT NOT NULL, nom_type VARCHAR(255) NOT NULL, description VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, mot_de_passe VARCHAR(255) NOT NULL, adresse VARCHAR(255) NOT NULL, telephone INT NOT NULL, admin_id INT DEFAULT NULL, type_user VARCHAR(255) NOT NULL, raison_sociale VARCHAR(255) DEFAULT NULL, secteur_activite VARCHAR(255) DEFAULT NULL, cin VARCHAR(255) DEFAULT NULL, date_naissance DATE DEFAULT NULL, numero_matricule_camion VARCHAR(255) DEFAULT NULL, type_vehicule VARCHAR(255) DEFAULT NULL, capacite_transport DOUBLE PRECISION DEFAULT NULL, zone_couverture VARCHAR(255) DEFAULT NULL, INDEX IDX_8D93D649642B8210 (admin_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE vente (id INT AUTO_INCREMENT NOT NULL, date_vente DATETIME NOT NULL, acheteur VARCHAR(255) NOT NULL, montant_total DOUBLE PRECISION NOT NULL, vendeur_id INT DEFAULT NULL, acheteurr_id INT DEFAULT NULL, INDEX IDX_888A2A4C858C065E (vendeur_id), INDEX IDX_888A2A4CA48F319E (acheteurr_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_60349993520D03A FOREIGN KEY (type_contrat_id) REFERENCES type_contrat (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_6034999315DF6236 FOREIGN KEY (user_concerner_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE contrat ADD CONSTRAINT FK_60349993642B8210 FOREIGN KEY (admin_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE dechet ADD CONSTRAINT FK_53C0FC60B93D2352 FOREIGN KEY (type_dechet_id) REFERENCES type_dechet (id)');
        $this->addSql('ALTER TABLE dechet ADD CONSTRAINT FK_53C0FC606D483D9F FOREIGN KEY (point_recyclage_id) REFERENCES point_recyclage (id)');
        $this->addSql('ALTER TABLE dechet ADD CONSTRAINT FK_53C0FC60659D30DE FOREIGN KEY (user_depot_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE dechet ADD CONSTRAINT FK_53C0FC6097C86FA4 FOREIGN KEY (transporteur_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE dechet_vendu ADD CONSTRAINT FK_C840080CDFB6242 FOREIGN KEY (dechet_id) REFERENCES dechet (id)');
        $this->addSql('ALTER TABLE dechet_vendu ADD CONSTRAINT FK_C840080C7DC7170A FOREIGN KEY (vente_id) REFERENCES vente (id)');
        $this->addSql('ALTER TABLE point_recyclage ADD CONSTRAINT FK_6419B2FB53C59D72 FOREIGN KEY (responsable_id) REFERENCES responsable_point (id)');
        $this->addSql('ALTER TABLE point_recyclage ADD CONSTRAINT FK_6419B2FB97C86FA4 FOREIGN KEY (transporteur_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE `user` ADD CONSTRAINT FK_8D93D649642B8210 FOREIGN KEY (admin_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE vente ADD CONSTRAINT FK_888A2A4C858C065E FOREIGN KEY (vendeur_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE vente ADD CONSTRAINT FK_888A2A4CA48F319E FOREIGN KEY (acheteurr_id) REFERENCES `user` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_60349993520D03A');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_6034999315DF6236');
        $this->addSql('ALTER TABLE contrat DROP FOREIGN KEY FK_60349993642B8210');
        $this->addSql('ALTER TABLE dechet DROP FOREIGN KEY FK_53C0FC60B93D2352');
        $this->addSql('ALTER TABLE dechet DROP FOREIGN KEY FK_53C0FC606D483D9F');
        $this->addSql('ALTER TABLE dechet DROP FOREIGN KEY FK_53C0FC60659D30DE');
        $this->addSql('ALTER TABLE dechet DROP FOREIGN KEY FK_53C0FC6097C86FA4');
        $this->addSql('ALTER TABLE dechet_vendu DROP FOREIGN KEY FK_C840080CDFB6242');
        $this->addSql('ALTER TABLE dechet_vendu DROP FOREIGN KEY FK_C840080C7DC7170A');
        $this->addSql('ALTER TABLE point_recyclage DROP FOREIGN KEY FK_6419B2FB53C59D72');
        $this->addSql('ALTER TABLE point_recyclage DROP FOREIGN KEY FK_6419B2FB97C86FA4');
        $this->addSql('ALTER TABLE `user` DROP FOREIGN KEY FK_8D93D649642B8210');
        $this->addSql('ALTER TABLE vente DROP FOREIGN KEY FK_888A2A4C858C065E');
        $this->addSql('ALTER TABLE vente DROP FOREIGN KEY FK_888A2A4CA48F319E');
        $this->addSql('DROP TABLE ahlem');
        $this->addSql('DROP TABLE contrat');
        $this->addSql('DROP TABLE dechet');
        $this->addSql('DROP TABLE dechet_vendu');
        $this->addSql('DROP TABLE point_recyclage');
        $this->addSql('DROP TABLE responsable_point');
        $this->addSql('DROP TABLE type_contrat');
        $this->addSql('DROP TABLE type_dechet');
        $this->addSql('DROP TABLE `user`');
        $this->addSql('DROP TABLE vente');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
