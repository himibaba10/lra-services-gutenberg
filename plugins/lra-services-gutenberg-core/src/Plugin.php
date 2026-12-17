<?php
/**
 * Main plugin bootstrapper.
 *
 * @package LraServices\Core
 */

declare(strict_types=1);

namespace LraServices\Core;


if (!defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Blocks\BlockRegistrar;
use LraServices\Core\Contracts\Registrable;

use LraServices\Core\PostTypes\Accreditation;
use LraServices\Core\PostTypes\CaseStudy;
use LraServices\Core\PostTypes\ComplianceService;

use LraServices\Core\Taxonomies\Sector;
use LraServices\Core\Taxonomies\RegulationStandard;

use LraServices\Core\Meta\ServiceMeta;
use LraServices\Core\Meta\BlockBindings;

use LraServices\Core\Forms\SurveyForm;

use LraServices\Core\Settings\SiteOptions;
use LraServices\Core\Settings\SiteOptionsBinding;
use LraServices\Core\Settings\SiteOptionsPage;

use LraServices\Core\Queries\ArchiveFilters;

use LraServices\Core\Assets\Slider;


final class Plugin
{
    private static ?self $instance = null;

    private bool $booted = false;

    private function __construct()
    {
    }

    public static function instance(): self
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function boot(): void
    {
        if ($this->booted) {
            return;
        }

        $this->booted = true;
        $this->register_services();
    }

    /**
     * @return list<Registrable>
     */
    private function get_services(): array
    {
        return [
            new ComplianceService(),
            new CaseStudy(),
            new Accreditation(),
            new Sector(),
            new RegulationStandard(),
            new ServiceMeta(),
            new SurveyForm(),
            new BlockRegistrar(),
            new SiteOptions(),
            new SiteOptionsPage(),
            new SiteOptionsBinding(),
            new BlockBindings(),
            new ArchiveFilters(),
            new Slider()
        ];
    }

    private function register_services(): void
    {
        foreach ($this->get_services() as $service) {
            $service->register();
        }
    }

    public static function activate(): void
    {
        (new ComplianceService())->register_post_type();
        (new CaseStudy())->register_post_type();
        (new Sector())->register_taxonomy();
        (new RegulationStandard())->register_taxonomy();

        flush_rewrite_rules();
    }

    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }
}
