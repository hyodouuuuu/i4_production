<?php

namespace App\Services;

use App\Models\PaperSubmission;
use JsonException;

class PublicationConsentSnapshot
{
    /**
     * @return array<string, mixed>
     */
    public function make(PaperSubmission $submission): array
    {
        $submission->loadMissing([
            'authors' => fn ($query) => $query->orderBy('author_order'),
            'publication',
        ]);

        $publication = $submission->publication;
        $additionalMetadata = $publication?->publication_metadata ?? [];

        return [
            'metadata_version' => (int) $submission->metadata_version,
            'title' => $publication?->publication_title ?: $submission->title,
            'abstract' => $submission->abstract,
            'keywords' => $submission->keywords ?? [],
            'research_category' => $submission->research_category,
            'language' => $submission->language,
            'authors' => $submission->authors
                ->sortBy('author_order')
                ->map(fn ($author): array => [
                    'author_name' => $author->author_name,
                    'affiliation' => $author->affiliation,
                    'author_order' => (int) $author->author_order,
                    'is_corresponding_author' => (bool) $author->is_corresponding_author,
                ])
                ->values()
                ->all(),
            'publication' => [
                'doi' => $publication?->doi,
                'citation' => $publication?->citation,
                'license' => $publication?->license,
                'publication_date' => $publication?->publication_date?->format('Y-m-d'),
                'publisher' => $publication?->publisher,
                'volume' => $publication?->volume,
                'issue' => $publication?->issue,
                'page_range' => $publication?->page_range,
                'additional_metadata' => $this->sortRecursively($additionalMetadata),
            ],
        ];
    }

    /**
     * @throws JsonException
     */
    public function hash(array $snapshot): string
    {
        return hash('sha256', json_encode(
            $snapshot,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
        ));
    }

    private function sortRecursively(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        if (! array_is_list($value)) {
            ksort($value);
        }

        foreach ($value as $key => $item) {
            $value[$key] = $this->sortRecursively($item);
        }

        return $value;
    }
}
