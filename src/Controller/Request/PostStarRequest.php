<?php declare(strict_types=1);

namespace App\Controller\Request;

use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Validator\Constraints as Assert;
class PostStarRequest
{
    public function __construct(
        #[Assert\Type('float')]
            #[Assert\NotBlank]
        public float $stars,
    ) {
        if ($this->stars > 5.0 || $this->stars < 1.0) {
            throw new BadRequestHttpException();
        }

        if (($this->stars * 10) % 5 !== 0) {
            throw new BadRequestHttpException();
        }
    }
}
