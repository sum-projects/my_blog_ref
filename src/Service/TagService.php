<?php declare(strict_types=1);

namespace App\Service;

use App\Controller\Request\CreateTagRequest;
use App\Entity\Tag;
use App\Repository\TagRepository;

class TagService
{
    public function __construct(
        private readonly TagRepository $tagRepository,
    ) {
    }

    public function newTag(CreateTagRequest $request): Tag
    {
        $tag = Tag::new($request->name);
        $this->tagRepository->save($tag);
        return $tag;
    }
}
