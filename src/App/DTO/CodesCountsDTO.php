<?php
/**
 * Description of CodesCountsDTO.php
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\Verification\DTO;

use Illuminate\Support\Collection;

/**
 * @extends Collection<int, CodeCountDTO>
 */
class CodesCountsDTO extends Collection
{
    /**
     * @param array<mixed> $items
     */
    public static function fromItems(array $items): static
    {
        $codeCounts = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $codeCounts[] = CodeCountDTO::fromArray($item);
        }

        return new static($codeCounts);
    }
}
