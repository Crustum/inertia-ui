<?php
declare(strict_types=1);

namespace TestApp\Model\Enum;

/**
 * Article publication status without human labels.
 */
enum UiArticleStatus: string
{
    case Unpublished = 'N';
    case Published = 'Y';
}
