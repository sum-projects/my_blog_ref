<?php declare(strict_types=1);

namespace App\Service;

use App\Controller\Request\CreateCategoryRequest;
use App\Controller\Response\SwitchCategory;
use App\Entity\Category;
use App\Entity\Post;
use App\Repository\CategoryRepository;
use App\Repository\PostRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Uid\Uuid;

class CategoryService
{
    public function __construct(
        private CategoryRepository $categoryRepository,
        private PostRepository $postRepository,
    ) {
    }

    public function newCategory(CreateCategoryRequest $request): Category
    {
        $category = Category::new($request->name);
        $this->categoryRepository->save($category);

        return $category;
    }

    public function activeSwitch(Uuid $id): SwitchCategory
    {
        $category = $this->categoryRepository->getOnyBy($id);

        if ($category === null) {
            return new SwitchCategory(false);
        }

        $postIds = array_map(
            fn (Post $post): Uuid => $post->id(),
            $this->postRepository->getByCategory($id)
        );

        if (count($postIds) > 0) {
            return new SwitchCategory(false, $postIds);
        }

        $category->activeSwitch();
        return new SwitchCategory(true);
    }

    public function canBeDisactivated(Uuid $id): array
    {
        $posts = $this->postRepository->getByCategory($id);

        return array_map(fn (Post $post): Uuid => $post->id(), $posts);
    }
}
