<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261205010700 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Synchronise les indexes et clés étrangères user_id des contenus CampusLink.';
    }

    public function up(Schema $schema): void
    {
        // La migration précédente a ajouté les colonnes user_id.
        // Cette migration met uniquement les indexes et clés étrangères
        // en conformité avec le mapping Doctrine actuel.
        $sql = [
            "ALTER TABLE annonce DROP FOREIGN KEY `FK_annonce_USER_ID`",
            "DROP INDEX idx_annonce_user_id ON annonce",
            "CREATE INDEX IDX_F65593E5A76ED395 ON annonce (user_id)",
            "ALTER TABLE annonce ADD CONSTRAINT `FK_annonce_USER_ID` FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL",

            "ALTER TABLE commentaire DROP INDEX IDX_67F068BC8D93D649, ADD INDEX IDX_67F068BCA76ED395 (user_id)",
            "ALTER TABLE commentaire DROP FOREIGN KEY `FK_67F068BC8D93D649`",
            "DROP INDEX IDX_COMMENTAIRE_USER_ID ON commentaire",
            "ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BCA76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL",

            "ALTER TABLE evenement DROP FOREIGN KEY `FK_evenement_USER_ID`",
            "DROP INDEX idx_evenement_user_id ON evenement",
            "CREATE INDEX IDX_B26681EA76ED395 ON evenement (user_id)",
            "ALTER TABLE evenement ADD CONSTRAINT `FK_evenement_USER_ID` FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL",

            "ALTER TABLE question DROP FOREIGN KEY `FK_question_USER_ID`",
            "DROP INDEX idx_question_user_id ON question",
            "CREATE INDEX IDX_B6F7494EA76ED395 ON question (user_id)",
            "ALTER TABLE question ADD CONSTRAINT `FK_question_USER_ID` FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL",

            "ALTER TABLE reponse DROP INDEX IDX_5FB6DEC78D93D649, ADD INDEX IDX_5FB6DEC7A76ED395 (user_id)",
            "ALTER TABLE reponse DROP FOREIGN KEY `FK_5FB6DEC78D93D649`",
            "DROP INDEX IDX_REPONSE_USER_ID ON reponse",
            "ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC7A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL",

            "ALTER TABLE ressource DROP FOREIGN KEY `FK_ressource_USER_ID`",
            "DROP INDEX idx_ressource_user_id ON ressource",
            "CREATE INDEX IDX_939F4544A76ED395 ON ressource (user_id)",
            "ALTER TABLE ressource ADD CONSTRAINT `FK_ressource_USER_ID` FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL",
        ];

        foreach ($sql as $query) {
            $this->addSql($query);
        }
    }

    public function down(Schema $schema): void
    {
        $this->addSql("ALTER TABLE annonce DROP FOREIGN KEY `FK_annonce_USER_ID`");
        $this->addSql("DROP INDEX IDX_F65593E5A76ED395 ON annonce");
        $this->addSql("CREATE INDEX idx_annonce_user_id ON annonce (user_id)");
        $this->addSql("ALTER TABLE annonce ADD CONSTRAINT `FK_annonce_USER_ID` FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL");

        $this->addSql("ALTER TABLE evenement DROP FOREIGN KEY `FK_evenement_USER_ID`");
        $this->addSql("DROP INDEX IDX_B26681EA76ED395 ON evenement");
        $this->addSql("CREATE INDEX idx_evenement_user_id ON evenement (user_id)");
        $this->addSql("ALTER TABLE evenement ADD CONSTRAINT `FK_evenement_USER_ID` FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL");

        $this->addSql("ALTER TABLE question DROP FOREIGN KEY `FK_question_USER_ID`");
        $this->addSql("DROP INDEX IDX_B6F7494EA76ED395 ON question");
        $this->addSql("CREATE INDEX idx_question_user_id ON question (user_id)");
        $this->addSql("ALTER TABLE question ADD CONSTRAINT `FK_question_USER_ID` FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL");

        $this->addSql("ALTER TABLE ressource DROP FOREIGN KEY `FK_ressource_USER_ID`");
        $this->addSql("DROP INDEX IDX_939F4544A76ED395 ON ressource");
        $this->addSql("CREATE INDEX idx_ressource_user_id ON ressource (user_id)");
        $this->addSql("ALTER TABLE ressource ADD CONSTRAINT `FK_ressource_USER_ID` FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL");

        $this->addSql("ALTER TABLE commentaire DROP FOREIGN KEY FK_67F068BCA76ED395");
        $this->addSql("DROP INDEX IDX_67F068BCA76ED395 ON commentaire");
        $this->addSql("CREATE INDEX IDX_COMMENTAIRE_USER_ID ON commentaire (user_id)");
        $this->addSql("ALTER TABLE commentaire ADD CONSTRAINT FK_67F068BC8D93D649 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL");

        $this->addSql("ALTER TABLE reponse DROP FOREIGN KEY FK_5FB6DEC7A76ED395");
        $this->addSql("DROP INDEX IDX_5FB6DEC7A76ED395 ON reponse");
        $this->addSql("CREATE INDEX IDX_REPONSE_USER_ID ON reponse (user_id)");
        $this->addSql("ALTER TABLE reponse ADD CONSTRAINT FK_5FB6DEC78D93D649 FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL");
    }
}
