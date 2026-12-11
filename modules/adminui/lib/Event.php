<?php
/**
 * @author   Laurent Jouanneau
 * @copyright 2026 Laurent Jouanneau
 * @link     http://jelix.org
 * @licence MIT
 */

namespace Jelix\AdminUI;

class Event extends \jEvent
{
    protected UIManager $uiManager;

    /**
     * @var string[]
     */
    protected array $contexts;

    /**
     * @param string $eventName the event name
     * @param UIManager $uiManager
     * @param string[] $contexts the canonical context name and all its aliases
     */
    public function __construct(string $eventName, UIManager $uiManager, array $contexts)
    {
        parent::__construct($eventName, []);
        $this->uiManager = $uiManager;
        $this->contexts = $contexts;
    }

    public function UI(): UIManager
    {
        return $this->uiManager;
    }

    public function isInContext(string $context): bool
    {
        return in_array($context, $this->contexts, true);
    }
}
