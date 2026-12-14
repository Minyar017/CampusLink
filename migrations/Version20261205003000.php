<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261205003000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Associe les réponses et commentaires aux utilisateurs qui les publient.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE reponse ADD user_id INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_5FB6DEC78D93D649 ON reponse (user_id)');
        $this->addSql('ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC78D93D649 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');

        $this->addSql('ALTER TABLE commentaire ADD user_id INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_67F068BC8D93D649 ON commentaire (user_id)');
        $this->addSql('ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BC8D93D649 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC78D93D649');
        $this->addSql('DROP INDEX IDX_5FB6DEC78D93D649 ON reponse');
        $this->addSql('ALTER TABLE reponse DROP user_id');

        $this->addSql('ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BC8D93D649');
        $this->addSql('DROP INDEX IDX_67F068BC8D93D649 ON commentaire');
        $this->addSql('ALTER TABLE commentaire DROP user_id');
    }
}
