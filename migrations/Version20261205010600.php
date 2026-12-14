<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261205010600 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute les profils utilisateurs et la propriété des contenus CampusLink.';
    }

    public function up(Schema $schema): void
    {
        // Cette migration peut être exécutée sur une base qui contient déjà
        // certaines colonnes (par exemple après une modification manuelle).
        // On vérifie donc chaque élément avant de l'ajouter.
        $schemaManager = $this->connection->createSchemaManager();

        if (!$schemaManager->introspectTable('user')->hasColumn('photo')) {
            $this->addSql("ALTER TABLE user ADD photo VARCHAR(255) DEFAULT NULL");
        }

        $tables = [
            'annonce',
            'evenement',
            'ressource',
            'question',
            'reponse',
            'commentaire',
        ];

        foreach ($tables as $tableName) {
            $table = $schemaManager->introspectTable($tableName);
            $indexName = 'IDX_' . strtoupper($tableName) . '_USER_ID';
            $foreignKeyName = 'FK_' . strtoupper($tableName) . '_USER_ID';

            if (!$table->hasColumn('user_id')) {
                $this->addSql("ALTER TABLE {$tableName} ADD user_id INT DEFAULT NULL");
                $table = $schemaManager->introspectTable($tableName);
            }

            if (!$table->hasIndex($indexName)) {
                $this->addSql("CREATE INDEX {$indexName} ON {$tableName} (user_id)");
                $table = $schemaManager->introspectTable($tableName);
            }

            $hasUserForeignKey = false;
            foreach ($table->getForeignKeys() as $foreignKey) {
                if ($foreignKey->getLocalColumns() === ['user_id'] && $foreignKey->getForeignTableName() === 'user') {
                    $hasUserForeignKey = true;
                    break;
                }
            }

            if (!$hasUserForeignKey) {
                $this->addSql("ALTER TABLE {$tableName} ADD CONSTRAINT {$foreignKeyName} FOREIGN KEY (user_id) REFERENCES user (id) ON DELETE SET NULL");
            }
        }
    }

    public function down(Schema $schema): void
    {
        $tables = ['annonce', 'evenement', 'ressource', 'question', 'reponse', 'commentaire'];

        foreach ($tables as $table) {
            $this->addSql("ALTER TABLE {$table} DROP FOREIGN KEY FK_{$table}_USER_ID");
            $this->addSql("DROP INDEX IDX_{$table}_USER_ID ON {$table}");
            $this->addSql("ALTER TABLE {$table} DROP user_id");
        }

        $this->addSql('ALTER TABLE user DROP photo');
    }
}
