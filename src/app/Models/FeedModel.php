<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

final class FeedModel extends Model
{
    protected $table         = 'feeds';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'slug',
        'name',
        'description',
        'visibility',
        'allow_new_packages',
        'allowed_package_types',
        'owner_user_id',
    ];

    /**
     * @return array<string, mixed>|null
     */
    public function findBySlug(string $slug): ?array
    {
        return $this->where('slug', strtolower($slug))->first();
    }

    /**
     * Every public feed for the home page, with what a visitor wants to know
     * before opening one: how many packages it holds and when something was
     * last published to it. One query, however many feeds there are.
     *
     * Only listed versions count towards "last published": a delisted one is
     * not something a consumer can see or install.
     *
     * @return list<array<string, mixed>> feed rows plus package_count and last_published_at
     */
    public function publicWithStats(): array
    {
        $feeds    = $this->db->prefixTable('feeds');
        $packages = $this->db->prefixTable('packages');
        $versions = $this->db->prefixTable('package_versions');

        $count = "(SELECT COUNT(*) FROM {$packages} p WHERE p.feed_id = {$feeds}.id)";
        $last  = "(SELECT MAX(v.created_at) FROM {$versions} v JOIN {$packages} p ON p.id = v.package_id"
            . " WHERE p.feed_id = {$feeds}.id AND v.is_listed = 1)";

        return $this->builder()
            ->select("{$feeds}.*, {$count} AS package_count, {$last} AS last_published_at", false)
            ->where('visibility', 'public')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();
    }

    /**
     * The package types this feed accepts. An empty list means any.
     *
     * @param array<string, mixed> $feed
     *
     * @return list<string>
     */
    public static function allowedPackageTypes(array $feed): array
    {
        $raw = $feed['allowed_package_types'] ?? null;

        if ($raw === null || $raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) ? array_values(array_map(strval(...), $decoded)) : [];
    }

    /**
     * @param array<string, mixed> $feed
     */
    public static function isPublic(array $feed): bool
    {
        return ($feed['visibility'] ?? 'public') === 'public';
    }
}
