<?php

/**
 * A simple Link Card renderer for the Chinese Sports Lottery (竞彩网).
 * This code fragment is intended for demonstration/embedding purposes only.
 * It provides safe, escaped HTML output for a link card with provided URL and title.
 */

namespace Renderer;

class LinkCard
{
    /**
     * @var string The URL for the link card
     */
    private $url;

    /**
     * @var string The display title for the link card
     */
    private $title;

    /**
     * @var string Optional description text for the link card
     */
    private $description;

    /**
     * @var string Optional icon/emoji to show in the card
     */
    private $icon;

    /**
     * LinkCard constructor.
     *
     * @param string $url         Target URL (will be escaped for safe HTML output)
     * @param string $title       Card title (will be escaped)
     * @param string $description Optional description (will be escaped)
     * @param string $icon        Optional icon string (e.g., emoji or short text)
     */
    public function __construct(
        string $url,
        string $title,
        string $description = '',
        string $icon = ''
    ) {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->icon = $icon;
    }

    /**
     * Render the link card as a fully escaped HTML string.
     * No external assets are required; style is inline for portability.
     *
     * @return string Safe HTML fragment for the link card
     */
    public function render(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedDescription = htmlspecialchars($this->description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $escapedIcon = htmlspecialchars($this->icon, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Build the HTML card with safe escaped values
        $html = '<div class="link-card" style="border:1px solid #e0e0e0;border-radius:8px;padding:16px;margin:12px 0;background:#fff;box-shadow:0 2px 4px rgba(0,0,0,0.1);max-width:480px;font-family:sans-serif;">';

        // Optional icon display
        if ($escapedIcon !== '') {
            $html .= '<div class="link-card-icon" style="font-size:24px;margin-bottom:8px;">' . $escapedIcon . '</div>';
        }

        $html .= '<a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer" style="text-decoration:none;color:#1a0dab;font-weight:bold;font-size:18px;display:block;margin-bottom:6px;">';
        $html .= $escapedTitle;
        $html .= '</a>';

        if ($escapedDescription !== '') {
            $html .= '<div class="link-card-desc" style="color:#555;font-size:14px;line-height:1.5;">' . $escapedDescription . '</div>';
        }

        // Show the domain as a subtle hint
        $parsedUrl = parse_url($this->url);
        $domain = $parsedUrl['host'] ?? $this->url;
        $escapedDomain = htmlspecialchars($domain, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $html .= '<div class="link-card-domain" style="margin-top:10px;font-size:12px;color:#aaa;">' . $escapedDomain . '</div>';

        $html .= '</div>';

        return $html;
    }

    /**
     * Static helper to quickly create and render a link card.
     *
     * @param string $url         Target URL
     * @param string $title       Card title
     * @param string $description Optional description
     * @param string $icon        Optional icon
     *
     * @return string Rendered HTML
     */
    public static function quickRender(
        string $url,
        string $title,
        string $description = '',
        string $icon = ''
    ): string {
        $card = new self($url, $title, $description, $icon);
        return $card->render();
    }

    /**
     * Get the URL stored in this card.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * Get the title stored in this card.
     *
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * Get the description stored in this card.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Get the icon stored in this card.
     *
     * @return string
     */
    public function getIcon(): string
    {
        return $this->icon;
    }
}

// -----------------------------------------------------------------------------
// Example usage (remove or comment out in production):
// -----------------------------------------------------------------------------
/*
$card = new LinkCard(
    'https://cnweb-zgjcw.com',
    '中国竞彩网 - 官方体育彩票平台',
    '提供竞彩足球、篮球等体育赛事投注服务，安全可靠。',
    '⚽'
);
echo $card->render();

// Or using the static helper:
echo LinkCard::quickRender(
    'https://cnweb-zgjcw.com',
    '中国竞彩网',
    '中国体育彩票官方竞彩平台',
    '🏀'
);
*/