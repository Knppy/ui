<?php

declare(strict_types=1);

namespace Knppy\Ui\Registry;

use Illuminate\Support\Facades\File;

class Installer
{
    /**
     * @param  array<mixed>  $componentsJson  The decoded components.json.
     */
    public function __construct(
        private readonly Registry $registry,
        private readonly array $componentsJson,
    ) {}

    /**
     * Create an installer from the project's components.json.
     *
     * @throws RegistryException
     */
    public static function fromProject(Registry $registry): self
    {
        $json = self::componentsJson();

        if ($json === null) {
            throw RegistryException::missingComponentsJson();
        }

        return new self(self::withProjectRegistries($registry, $json), $json);
    }

    /**
     * Merge the registries of the project's components.json (if any) into a registry.
     */
    public static function projectRegistry(Registry $registry): Registry
    {
        return self::withProjectRegistries($registry, self::componentsJson() ?? []);
    }

    /**
     * Read the project's components.json.
     *
     * @return array<mixed>|null
     */
    private static function componentsJson(): ?array
    {
        $path = base_path('components.json');

        $json = File::isFile($path) ? json_decode(File::get($path), true) : null;

        return is_array($json) ? $json : null;
    }

    /**
     * @param  array<mixed>  $json
     */
    private static function withProjectRegistries(Registry $registry, array $json): Registry
    {
        $registries = is_array($json['registries'] ?? null) ? array_filter($json['registries'], is_string(...)) : [];

        return $registry->withRegistries($registries);
    }

    /**
     * The registry this installer resolves items from.
     */
    public function registry(): Registry
    {
        return $this->registry;
    }

    /**
     * Install items and their registry dependencies into the project.
     *
     * Everything is resolved before the first file is written, so an unknown
     * component or missing alias leaves the project untouched. Overwriting only
     * applies to the given items: existing files of dependencies are kept.
     *
     * @param  list<string>|string  $references
     *
     * @throws RegistryException
     */
    public function install(array|string $references, bool $overwrite = false): InstallResult
    {
        $references = (array) $references;
        $items = $this->registry->resolveAll($references);
        $requested = array_map($this->registry->qualify(...), $references);

        $result = new InstallResult;
        $files = [];

        foreach ($items as $key => $item) {
            $replace = $overwrite && in_array($key, $requested, true);

            foreach ($item->files as $file) {
                $path = trim($this->aliasFor($file->type), '/').'/'.$file->path;

                // Items can share a file: write it once, preferring a requested item.
                if (! isset($files[$path]) || ($replace && ! $files[$path]['replace'])) {
                    $files[$path] = ['content' => $file->content, 'replace' => $replace];
                }
            }

            $result = $result->merge(new InstallResult(
                composerDependencies: $item->composerDependencies,
                npmDependencies: $item->npmDependencies,
                fallbacks: $item->source === RegistrySource::Fallback ? [$item->name] : [],
            ));
        }

        return $result->merge($this->write($files));
    }

    /**
     * Write files into the project, keeping existing ones unless they may be replaced.
     *
     * @param  array<string, array{content: string, replace: bool}>  $files  Keyed by project-relative path.
     */
    private function write(array $files): InstallResult
    {
        $written = [];
        $skipped = [];

        foreach ($files as $path => $file) {
            $absolute = base_path($path);

            if (File::exists($absolute) && ! $file['replace']) {
                $skipped[] = $path;

                continue;
            }

            File::ensureDirectoryExists(dirname($absolute));
            File::put($absolute, $file['content']);

            $written[] = $path;
        }

        return new InstallResult($written, $skipped);
    }

    /**
     * Get the project-relative directory for a file type.
     *
     * @throws RegistryException
     */
    private function aliasFor(string $type): string
    {
        $alias = match ($type) {
            'registry:ui' => 'ui',
            'registry:js' => 'js',
            default => 'components',
        };

        $aliases = is_array($this->componentsJson['aliases'] ?? null) ? $this->componentsJson['aliases'] : [];
        $path = $aliases[$alias] ?? null;

        if (! is_string($path) || trim($path, '/') === '') {
            throw RegistryException::missingAlias($alias);
        }

        return $path;
    }
}
