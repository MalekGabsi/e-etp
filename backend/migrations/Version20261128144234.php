<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261128144234 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE act (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, act_type_id INT DEFAULT NULL, act_sub_type_id INT DEFAULT NULL, profile_id INT DEFAULT NULL, INDEX IDX_AFECF544B9646739 (act_type_id), INDEX IDX_AFECF544391B85FA (act_sub_type_id), INDEX IDX_AFECF544CCFA12B8 (profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE act_modality (id INT NOT NULL, type VARCHAR(100) NOT NULL, collective TINYINT NOT NULL, visio TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE act_sub_type (id INT NOT NULL, label VARCHAR(100) NOT NULL, act_type_id INT DEFAULT NULL, INDEX IDX_9D37AAF5B9646739 (act_type_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE act_type (id INT NOT NULL, label VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE appointment (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, app_date_start DATETIME NOT NULL, app_date_end DATETIME NOT NULL, duration INT NOT NULL, nb_places INT NOT NULL, nb_taken INT NOT NULL, profile_id INT DEFAULT NULL, act_id INT DEFAULT NULL, modality_id INT DEFAULT NULL, establishment_id INT DEFAULT NULL, INDEX IDX_FE38F844CCFA12B8 (profile_id), INDEX IDX_FE38F844D1A55B28 (act_id), INDEX IDX_FE38F8442D6D889B (modality_id), INDEX IDX_FE38F8448565851 (establishment_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE establishment (id INT AUTO_INCREMENT NOT NULL, denomination VARCHAR(255) NOT NULL, approved TINYINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etp_answer (id INT AUTO_INCREMENT NOT NULL, payload JSON NOT NULL, summary LONGTEXT NOT NULL, score INT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, attempt_id INT NOT NULL, created_by_profile_id INT DEFAULT NULL, updated_by_profile_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_6BD9D6D3B191BE6B (attempt_id), INDEX IDX_6BD9D6D3FFA30A58 (created_by_profile_id), INDEX IDX_6BD9D6D35F56EBA6 (updated_by_profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etp_attempt (id INT AUTO_INCREMENT NOT NULL, client_id VARCHAR(64) NOT NULL, activity_id VARCHAR(64) NOT NULL, round INT NOT NULL, number INT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, session_id INT NOT NULL, patient_profile_id INT NOT NULL, created_by_profile_id INT DEFAULT NULL, updated_by_profile_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_4C8351D319EB6921 (client_id), INDEX IDX_4C8351D3613FECDF81C06096C5EEEA34 (session_id, activity_id, round), INDEX IDX_4C8351D3613FECDF (session_id), INDEX IDX_4C8351D37A3AB457 (patient_profile_id), INDEX IDX_4C8351D3FFA30A58 (created_by_profile_id), INDEX IDX_4C8351D35F56EBA6 (updated_by_profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etp_program (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, objectives JSON NOT NULL, archived TINYINT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, establishment_id INT DEFAULT NULL, created_by_profile_id INT DEFAULT NULL, updated_by_profile_id INT DEFAULT NULL, INDEX IDX_C68224318565851 (establishment_id), INDEX IDX_C6822431FFA30A58 (created_by_profile_id), INDEX IDX_C68224315F56EBA6 (updated_by_profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etp_program_workshop (id INT AUTO_INCREMENT NOT NULL, position INT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, program_id INT NOT NULL, workshop_id INT NOT NULL, created_by_profile_id INT DEFAULT NULL, updated_by_profile_id INT DEFAULT NULL, INDEX IDX_29E1F9EB3EB8070A (program_id), INDEX IDX_29E1F9EB1FDCE57C (workshop_id), INDEX IDX_29E1F9EBFFA30A58 (created_by_profile_id), INDEX IDX_29E1F9EB5F56EBA6 (updated_by_profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etp_session (id INT AUTO_INCREMENT NOT NULL, status VARCHAR(20) NOT NULL, active_activity_id VARCHAR(64) DEFAULT NULL, mode VARCHAR(10) DEFAULT NULL, round INT NOT NULL, shared_results JSON NOT NULL, ended_at DATETIME DEFAULT NULL, snapshot JSON NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, appointment_id INT NOT NULL, workshop_version_id INT NOT NULL, created_by_profile_id INT DEFAULT NULL, updated_by_profile_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_842B8661E5B533F9 (appointment_id), INDEX IDX_842B8661CC42BE60 (workshop_version_id), INDEX IDX_842B8661FFA30A58 (created_by_profile_id), INDEX IDX_842B86615F56EBA6 (updated_by_profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etp_workshop (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, archived TINYINT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, establishment_id INT DEFAULT NULL, created_by_profile_id INT DEFAULT NULL, updated_by_profile_id INT DEFAULT NULL, INDEX IDX_20302A948565851 (establishment_id), INDEX IDX_20302A94FFA30A58 (created_by_profile_id), INDEX IDX_20302A945F56EBA6 (updated_by_profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etp_workshop_version (id INT AUTO_INCREMENT NOT NULL, version INT NOT NULL, activities JSON NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, workshop_id INT NOT NULL, created_by_profile_id INT DEFAULT NULL, updated_by_profile_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_CEE8C6CE1FDCE57CBF1CD3C3 (workshop_id, version), INDEX IDX_CEE8C6CE1FDCE57C (workshop_id), INDEX IDX_CEE8C6CEFFA30A58 (created_by_profile_id), INDEX IDX_CEE8C6CE5F56EBA6 (updated_by_profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE patient_appointment (id INT AUTO_INCREMENT NOT NULL, presence TINYINT NOT NULL, appointment_id INT NOT NULL, profile_id INT NOT NULL, INDEX IDX_CE3BC70BE5B533F9 (appointment_id), INDEX IDX_CE3BC70BCCFA12B8 (profile_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE profile (id INT AUTO_INCREMENT NOT NULL, current_profile TINYINT NOT NULL, default_profile TINYINT NOT NULL, is_administrator TINYINT NOT NULL, is_partner_establishment TINYINT NOT NULL, is_professional TINYINT NOT NULL, approved TINYINT NOT NULL, enabled TINYINT NOT NULL, user_id INT NOT NULL, profile_type_id INT NOT NULL, establishment_id INT DEFAULT NULL, INDEX IDX_8157AA0FA76ED395 (user_id), INDEX IDX_8157AA0F16F2520F (profile_type_id), INDEX IDX_8157AA0F8565851 (establishment_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE profile_type (id INT NOT NULL, label VARCHAR(50) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE `user` (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, roles JSON NOT NULL, first_name VARCHAR(100) NOT NULL, last_name VARCHAR(100) NOT NULL, phone VARCHAR(30) DEFAULT NULL, enabled TINYINT NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE act ADD CONSTRAINT FK_AFECF544B9646739 FOREIGN KEY (act_type_id) REFERENCES act_type (id)');
        $this->addSql('ALTER TABLE act ADD CONSTRAINT FK_AFECF544391B85FA FOREIGN KEY (act_sub_type_id) REFERENCES act_sub_type (id)');
        $this->addSql('ALTER TABLE act ADD CONSTRAINT FK_AFECF544CCFA12B8 FOREIGN KEY (profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE act_sub_type ADD CONSTRAINT FK_9D37AAF5B9646739 FOREIGN KEY (act_type_id) REFERENCES act_type (id)');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F844CCFA12B8 FOREIGN KEY (profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F844D1A55B28 FOREIGN KEY (act_id) REFERENCES act (id)');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F8442D6D889B FOREIGN KEY (modality_id) REFERENCES act_modality (id)');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_FE38F8448565851 FOREIGN KEY (establishment_id) REFERENCES establishment (id)');
        $this->addSql('ALTER TABLE etp_answer ADD CONSTRAINT FK_6BD9D6D3B191BE6B FOREIGN KEY (attempt_id) REFERENCES etp_attempt (id)');
        $this->addSql('ALTER TABLE etp_answer ADD CONSTRAINT FK_6BD9D6D3FFA30A58 FOREIGN KEY (created_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_answer ADD CONSTRAINT FK_6BD9D6D35F56EBA6 FOREIGN KEY (updated_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_attempt ADD CONSTRAINT FK_4C8351D3613FECDF FOREIGN KEY (session_id) REFERENCES etp_session (id)');
        $this->addSql('ALTER TABLE etp_attempt ADD CONSTRAINT FK_4C8351D37A3AB457 FOREIGN KEY (patient_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_attempt ADD CONSTRAINT FK_4C8351D3FFA30A58 FOREIGN KEY (created_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_attempt ADD CONSTRAINT FK_4C8351D35F56EBA6 FOREIGN KEY (updated_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_program ADD CONSTRAINT FK_C68224318565851 FOREIGN KEY (establishment_id) REFERENCES establishment (id)');
        $this->addSql('ALTER TABLE etp_program ADD CONSTRAINT FK_C6822431FFA30A58 FOREIGN KEY (created_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_program ADD CONSTRAINT FK_C68224315F56EBA6 FOREIGN KEY (updated_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_program_workshop ADD CONSTRAINT FK_29E1F9EB3EB8070A FOREIGN KEY (program_id) REFERENCES etp_program (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE etp_program_workshop ADD CONSTRAINT FK_29E1F9EB1FDCE57C FOREIGN KEY (workshop_id) REFERENCES etp_workshop (id)');
        $this->addSql('ALTER TABLE etp_program_workshop ADD CONSTRAINT FK_29E1F9EBFFA30A58 FOREIGN KEY (created_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_program_workshop ADD CONSTRAINT FK_29E1F9EB5F56EBA6 FOREIGN KEY (updated_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_session ADD CONSTRAINT FK_842B8661E5B533F9 FOREIGN KEY (appointment_id) REFERENCES appointment (id)');
        $this->addSql('ALTER TABLE etp_session ADD CONSTRAINT FK_842B8661CC42BE60 FOREIGN KEY (workshop_version_id) REFERENCES etp_workshop_version (id)');
        $this->addSql('ALTER TABLE etp_session ADD CONSTRAINT FK_842B8661FFA30A58 FOREIGN KEY (created_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_session ADD CONSTRAINT FK_842B86615F56EBA6 FOREIGN KEY (updated_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_workshop ADD CONSTRAINT FK_20302A948565851 FOREIGN KEY (establishment_id) REFERENCES establishment (id)');
        $this->addSql('ALTER TABLE etp_workshop ADD CONSTRAINT FK_20302A94FFA30A58 FOREIGN KEY (created_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_workshop ADD CONSTRAINT FK_20302A945F56EBA6 FOREIGN KEY (updated_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_workshop_version ADD CONSTRAINT FK_CEE8C6CE1FDCE57C FOREIGN KEY (workshop_id) REFERENCES etp_workshop (id)');
        $this->addSql('ALTER TABLE etp_workshop_version ADD CONSTRAINT FK_CEE8C6CEFFA30A58 FOREIGN KEY (created_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE etp_workshop_version ADD CONSTRAINT FK_CEE8C6CE5F56EBA6 FOREIGN KEY (updated_by_profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE patient_appointment ADD CONSTRAINT FK_CE3BC70BE5B533F9 FOREIGN KEY (appointment_id) REFERENCES appointment (id)');
        $this->addSql('ALTER TABLE patient_appointment ADD CONSTRAINT FK_CE3BC70BCCFA12B8 FOREIGN KEY (profile_id) REFERENCES profile (id)');
        $this->addSql('ALTER TABLE profile ADD CONSTRAINT FK_8157AA0FA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE profile ADD CONSTRAINT FK_8157AA0F16F2520F FOREIGN KEY (profile_type_id) REFERENCES profile_type (id)');
        $this->addSql('ALTER TABLE profile ADD CONSTRAINT FK_8157AA0F8565851 FOREIGN KEY (establishment_id) REFERENCES establishment (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE act DROP FOREIGN KEY FK_AFECF544B9646739');
        $this->addSql('ALTER TABLE act DROP FOREIGN KEY FK_AFECF544391B85FA');
        $this->addSql('ALTER TABLE act DROP FOREIGN KEY FK_AFECF544CCFA12B8');
        $this->addSql('ALTER TABLE act_sub_type DROP FOREIGN KEY FK_9D37AAF5B9646739');
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F844CCFA12B8');
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F844D1A55B28');
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F8442D6D889B');
        $this->addSql('ALTER TABLE appointment DROP FOREIGN KEY FK_FE38F8448565851');
        $this->addSql('ALTER TABLE etp_answer DROP FOREIGN KEY FK_6BD9D6D3B191BE6B');
        $this->addSql('ALTER TABLE etp_answer DROP FOREIGN KEY FK_6BD9D6D3FFA30A58');
        $this->addSql('ALTER TABLE etp_answer DROP FOREIGN KEY FK_6BD9D6D35F56EBA6');
        $this->addSql('ALTER TABLE etp_attempt DROP FOREIGN KEY FK_4C8351D3613FECDF');
        $this->addSql('ALTER TABLE etp_attempt DROP FOREIGN KEY FK_4C8351D37A3AB457');
        $this->addSql('ALTER TABLE etp_attempt DROP FOREIGN KEY FK_4C8351D3FFA30A58');
        $this->addSql('ALTER TABLE etp_attempt DROP FOREIGN KEY FK_4C8351D35F56EBA6');
        $this->addSql('ALTER TABLE etp_program DROP FOREIGN KEY FK_C68224318565851');
        $this->addSql('ALTER TABLE etp_program DROP FOREIGN KEY FK_C6822431FFA30A58');
        $this->addSql('ALTER TABLE etp_program DROP FOREIGN KEY FK_C68224315F56EBA6');
        $this->addSql('ALTER TABLE etp_program_workshop DROP FOREIGN KEY FK_29E1F9EB3EB8070A');
        $this->addSql('ALTER TABLE etp_program_workshop DROP FOREIGN KEY FK_29E1F9EB1FDCE57C');
        $this->addSql('ALTER TABLE etp_program_workshop DROP FOREIGN KEY FK_29E1F9EBFFA30A58');
        $this->addSql('ALTER TABLE etp_program_workshop DROP FOREIGN KEY FK_29E1F9EB5F56EBA6');
        $this->addSql('ALTER TABLE etp_session DROP FOREIGN KEY FK_842B8661E5B533F9');
        $this->addSql('ALTER TABLE etp_session DROP FOREIGN KEY FK_842B8661CC42BE60');
        $this->addSql('ALTER TABLE etp_session DROP FOREIGN KEY FK_842B8661FFA30A58');
        $this->addSql('ALTER TABLE etp_session DROP FOREIGN KEY FK_842B86615F56EBA6');
        $this->addSql('ALTER TABLE etp_workshop DROP FOREIGN KEY FK_20302A948565851');
        $this->addSql('ALTER TABLE etp_workshop DROP FOREIGN KEY FK_20302A94FFA30A58');
        $this->addSql('ALTER TABLE etp_workshop DROP FOREIGN KEY FK_20302A945F56EBA6');
        $this->addSql('ALTER TABLE etp_workshop_version DROP FOREIGN KEY FK_CEE8C6CE1FDCE57C');
        $this->addSql('ALTER TABLE etp_workshop_version DROP FOREIGN KEY FK_CEE8C6CEFFA30A58');
        $this->addSql('ALTER TABLE etp_workshop_version DROP FOREIGN KEY FK_CEE8C6CE5F56EBA6');
        $this->addSql('ALTER TABLE patient_appointment DROP FOREIGN KEY FK_CE3BC70BE5B533F9');
        $this->addSql('ALTER TABLE patient_appointment DROP FOREIGN KEY FK_CE3BC70BCCFA12B8');
        $this->addSql('ALTER TABLE profile DROP FOREIGN KEY FK_8157AA0FA76ED395');
        $this->addSql('ALTER TABLE profile DROP FOREIGN KEY FK_8157AA0F16F2520F');
        $this->addSql('ALTER TABLE profile DROP FOREIGN KEY FK_8157AA0F8565851');
        $this->addSql('DROP TABLE act');
        $this->addSql('DROP TABLE act_modality');
        $this->addSql('DROP TABLE act_sub_type');
        $this->addSql('DROP TABLE act_type');
        $this->addSql('DROP TABLE appointment');
        $this->addSql('DROP TABLE establishment');
        $this->addSql('DROP TABLE etp_answer');
        $this->addSql('DROP TABLE etp_attempt');
        $this->addSql('DROP TABLE etp_program');
        $this->addSql('DROP TABLE etp_program_workshop');
        $this->addSql('DROP TABLE etp_session');
        $this->addSql('DROP TABLE etp_workshop');
        $this->addSql('DROP TABLE etp_workshop_version');
        $this->addSql('DROP TABLE patient_appointment');
        $this->addSql('DROP TABLE profile');
        $this->addSql('DROP TABLE profile_type');
        $this->addSql('DROP TABLE `user`');
    }
}
