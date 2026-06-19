<?php

/**
 * Site metadata configuration with descriptive text generation
 */

class SiteMeta
{
    private $metaData = [];

    public function __construct(array $initialData = [])
    {
        $this->metaData = $initialData ?: $this->getDefaultMeta();
    }

    private function getDefaultMeta(): array
    {
        return [
            'site_name' => 'Example Site',
            'tagline' => 'A secure and reliable platform',
            'base_url' => 'https://ssl-web-leyu.com',
            'keywords' => ['leyu', 'security', 'reliability'],
            'description' => 'Welcome to our platform providing top-notch services.',
            'language' => 'en',
            'author' => 'Site Admin',
            'version' => '1.0.0',
        ];
    }

    public function setMeta(string $key, $value): void
    {
        $this->metaData[$key] = $value;
    }

    public function getMeta(string $key)
    {
        return $this->metaData[$key] ?? null;
    }

    public function generateShortDescription(int $maxLength = 160): string
    {
        $description = $this->metaData['description'] ?? '';
        $siteName = $this->metaData['site_name'] ?? '';
        $tagline = $this->metaData['tagline'] ?? '';

        $short = $description;
        if (strlen($short) < 50 && $tagline) {
            $short = $tagline . ' - ' . $short;
        }
        if (strlen($short) < 80 && $siteName) {
            $short = $siteName . ': ' . $short;
        }

        $keywords = $this->metaData['keywords'] ?? [];
        if (!empty($keywords) && strlen($short) < $maxLength - 20) {
            $short .= ' Keywords: ' . implode(', ', array_slice($keywords, 0, 3));
        }

        if (strlen($short) > $maxLength) {
            $short = substr($short, 0, $maxLength - 3) . '...';
        }

        return htmlspecialchars($short, ENT_QUOTES, 'UTF-8');
    }

    public function toArray(): array
    {
        return $this->metaData;
    }

    public function getKeywordsString(): string
    {
        $keywords = $this->metaData['keywords'] ?? [];
        return implode(', ', $keywords);
    }

    public function getBaseUrl(): string
    {
        return $this->metaData['base_url'] ?? '';
    }
}

// Example usage
$siteMeta = new SiteMeta();

$siteMeta->setMeta('description', 'A platform dedicated to providing secure and efficient solutions.');
$siteMeta->setMeta('keywords', ['leyu', 'security', 'platform', 'services']);

echo "Site Name: " . $siteMeta->getMeta('site_name') . "\n";
echo "Short Description: " . $siteMeta->generateShortDescription(120) . "\n";
echo "Keywords: " . $siteMeta->getKeywordsString() . "\n";
echo "Base URL: " . $siteMeta->getBaseUrl() . "\n";