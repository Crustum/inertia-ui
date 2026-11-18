<?php
declare(strict_types=1);

namespace TestApp\Model\Enum;

use Cake\Database\Type\EnumLabelInterface;

/**
 * Meeting publication status with human labels.
 */
enum UiMeetingStatus: int implements EnumLabelInterface
{
    case Draft = 0;
    case Published = 1;
    case Archived = 2;

    /**
     * @inheritDoc
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Published => 'Published',
            self::Archived => 'Archived',
        };
    }
}
