<?php

declare(strict_types=1);

namespace Drupal\drush_class_requirements\Install\Requirements;

use Drupal\Core\Extension\InstallRequirementsInterface;
use Drupal\Core\Extension\Requirement\RequirementSeverity;

/**
 * Install time requirements for drush_class_requirements.
 */
class DrushClassRequirements implements InstallRequirementsInterface
{
    /**
     * {@inheritdoc}
     */
    public static function getRequirements(): array
    {
        $requirements = [];
        if (getenv('UNISH_FAIL_INSTALL_REQUIREMENTS') === 'drush_class_requirements') {
            $requirements['drush_class_requirements'] = [
                'title' => t('Drush class requirements: installation failure'),
                'description' => t('Class install requirements not met.'),
                'severity' => RequirementSeverity::Error,
            ];
        }

        return $requirements;
    }
}
