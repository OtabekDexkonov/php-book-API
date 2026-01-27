<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

// Bundles import qilish
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\SecurityBundle\SecurityBundle;
use Doctrine\Bundle\DoctrineBundle\DoctrineBundle;
use Doctrine\Bundle\MigrationsBundle\DoctrineMigrationsBundle;
use Nelmio\CorsBundle\NelmioCorsBundle;
use ApiPlatform\Symfony\Bundle\ApiPlatformBundle;
use Lexik\Bundle\JWTAuthenticationBundle\LexikJWTAuthenticationBundle;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Bundle\MakerBundle\MakerBundle;

class Kernel extends BaseKernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        $bundles = [
            new FrameworkBundle(),
            new SecurityBundle(),
            new DoctrineBundle(),
            new DoctrineMigrationsBundle(),
            new NelmioCorsBundle(),
            new ApiPlatformBundle(),
            new LexikJWTAuthenticationBundle(), // ✅ Qo‘shildi
            new TwigBundle(),
            new MakerBundle(), // dev muhitida ishlashi mumkin
        ];

        foreach ($bundles as $bundle) {
            yield $bundle;
        }
    }
}
