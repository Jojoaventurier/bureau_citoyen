<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260215151836 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE actor (id INT AUTO_INCREMENT NOT NULL, first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, photo VARCHAR(255) DEFAULT NULL, birth_date DATE DEFAULT NULL, biography LONGTEXT DEFAULT NULL, slug VARCHAR(255) NOT NULL, parliamentary_id VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE group_vote (id INT AUTO_INCREMENT NOT NULL, count_for INT DEFAULT NULL, count_against INT DEFAULT NULL, count_abstain INT DEFAULT NULL, scrutin_id INT DEFAULT NULL, political_party_id INT DEFAULT NULL, INDEX IDX_734ADE148D574414 (scrutin_id), INDEX IDX_734ADE1427268D9C (political_party_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE individual_vote (id INT AUTO_INCREMENT NOT NULL, position VARCHAR(255) DEFAULT NULL, scrutin_id INT DEFAULT NULL, actor_id INT DEFAULT NULL, INDEX IDX_92D21FD78D574414 (scrutin_id), INDEX IDX_92D21FD710DAF24A (actor_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE mandate (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(50) DEFAULT NULL, institution VARCHAR(255) DEFAULT NULL, start_date DATE NOT NULL, end_date DATE DEFAULT NULL, constituency VARCHAR(255) DEFAULT NULL, is_current TINYINT DEFAULT NULL, circonscription VARCHAR(255) DEFAULT NULL, actor_id INT DEFAULT NULL, political_party_id INT DEFAULT NULL, INDEX IDX_197D0FEE10DAF24A (actor_id), INDEX IDX_197D0FEE27268D9C (political_party_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE political_party (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, acronym VARCHAR(20) DEFAULT NULL, color_code VARCHAR(7) DEFAULT NULL, logo VARCHAR(255) DEFAULT NULL, orientation VARCHAR(255) DEFAULT NULL, position_index INT DEFAULT NULL, organe_ref VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE scrutin (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, official_title LONGTEXT NOT NULL, number INT DEFAULT NULL, date DATETIME NOT NULL, description LONGTEXT DEFAULT NULL, total_for INT DEFAULT NULL, total_against INT DEFAULT NULL, total_abstain INT DEFAULT NULL, suffrages_exprimes INT DEFAULT NULL, result VARCHAR(255) DEFAULT NULL, type_vote VARCHAR(255) DEFAULT NULL, demandeur VARCHAR(255) DEFAULT NULL, external_id VARCHAR(255) DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE group_vote ADD CONSTRAINT FK_734ADE148D574414 FOREIGN KEY (scrutin_id) REFERENCES scrutin (id)');
        $this->addSql('ALTER TABLE group_vote ADD CONSTRAINT FK_734ADE1427268D9C FOREIGN KEY (political_party_id) REFERENCES political_party (id)');
        $this->addSql('ALTER TABLE individual_vote ADD CONSTRAINT FK_92D21FD78D574414 FOREIGN KEY (scrutin_id) REFERENCES scrutin (id)');
        $this->addSql('ALTER TABLE individual_vote ADD CONSTRAINT FK_92D21FD710DAF24A FOREIGN KEY (actor_id) REFERENCES actor (id)');
        $this->addSql('ALTER TABLE mandate ADD CONSTRAINT FK_197D0FEE10DAF24A FOREIGN KEY (actor_id) REFERENCES actor (id)');
        $this->addSql('ALTER TABLE mandate ADD CONSTRAINT FK_197D0FEE27268D9C FOREIGN KEY (political_party_id) REFERENCES political_party (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE group_vote DROP FOREIGN KEY FK_734ADE148D574414');
        $this->addSql('ALTER TABLE group_vote DROP FOREIGN KEY FK_734ADE1427268D9C');
        $this->addSql('ALTER TABLE individual_vote DROP FOREIGN KEY FK_92D21FD78D574414');
        $this->addSql('ALTER TABLE individual_vote DROP FOREIGN KEY FK_92D21FD710DAF24A');
        $this->addSql('ALTER TABLE mandate DROP FOREIGN KEY FK_197D0FEE10DAF24A');
        $this->addSql('ALTER TABLE mandate DROP FOREIGN KEY FK_197D0FEE27268D9C');
        $this->addSql('DROP TABLE actor');
        $this->addSql('DROP TABLE group_vote');
        $this->addSql('DROP TABLE individual_vote');
        $this->addSql('DROP TABLE mandate');
        $this->addSql('DROP TABLE political_party');
        $this->addSql('DROP TABLE scrutin');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
