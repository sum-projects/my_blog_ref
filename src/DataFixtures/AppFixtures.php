<?php declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Blog;
use App\Entity\Category;
use App\Entity\Comment;
use App\Entity\CommentVote;
use App\Entity\Post;
use App\Entity\PostStar;
use App\Entity\Tag;
use App\Entity\User;
use App\Enum\CommentStatus;
use App\Enum\CommentVote as CommentVoteEnum;
use App\Enum\PostStatus;
use App\Enum\RoleUser;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as Faker;
use Faker\Generator;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Uid\Uuid;

class AppFixtures extends Fixture
{

    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Faker::create();

        $users = $this->createUsers($manager, $faker);

        $authors = array_values(array_filter(
            $users,
            fn(User $user) => $user->isAuthor()
        ));

        $categories = $this->createCategories($manager, $faker);
        $tags = $this->createTags($manager, $faker);

        $blogs = $this->createBlogs(
            $manager,
            $faker,
            $authors,
            $categories,
            $tags
        );

        $posts = $this->createPosts(
            $manager,
            $faker,
            $blogs
        );

        $comments = $this->createComments(
            $manager,
            $faker,
            $posts
        );

        $this->createPostStars($manager, $posts, $users);

        $this->createCommentVotes($manager, $comments, $users);

        $manager->flush();
    }

    private function createUsers(
        ObjectManager $manager,
        Generator $faker
    ): array {

        $users = [];

        for ($i = 0; $i < 20; $i++) {

            $user = match (true) {

                $i === 2 => User::newAdmin(
                    'admin@blog.com',
                    $faker->userName()
                ),

                $i % 5 === 0 => User::newAuthor(
                    $faker->email(),
                    $faker->userName()
                ),

                default => User::newUser(
                    $faker->email(),
                    $faker->userName()
                ),
            };

            $user->setPassword(
                $this->passwordHasher->hashPassword(
                    $user,
                    'qwe'
                )
            );

            $manager->persist($user);

            $users[] = $user;
        }

        return $users;
    }

    private function createCategories(
        ObjectManager $manager,
        Generator $faker
    ): array {

        $categories = [];

        for ($i = 0; $i < 15; $i++) {

            $category = new Category(
                Uuid::v4(),
                $faker->words(
                    random_int(1, 3),
                    true
                ),
                true,
                new DateTimeImmutable()
            );

            $categories[] = $category;

            $manager->persist($category);
        }

        return $categories;
    }

    private function createTags(
        ObjectManager $manager,
        Generator $faker
    ): array {

        $tags = [];

        for ($i = 0; $i < 50; $i++) {

            $tag = new Tag(
                Uuid::v4(),
                $faker->word(),
                new DateTimeImmutable()
            );

            $tags[] = $tag;

            $manager->persist($tag);
        }

        return $tags;
    }



    private function createBlogs(
        ObjectManager $manager,
        Generator $faker,
        array $authors,
        array $categories,
        array $tags
    ): array {
        $blogs = [];

        for ($i = 0; $i < 20; $i++) {

            $owner = $this->randomItem($authors);

            $blogAuthors = $this->randomItems($authors, 15);

            if (!in_array($owner, $blogAuthors, true)) {
                $blogAuthors[] = $owner;
            }

            $blog = new Blog(
                Uuid::v4(),
                $faker->sentence(3),
                $faker->paragraph(),
                $owner,
                new ArrayCollection($blogAuthors),
                new ArrayCollection(),
                $this->randomItem($categories),
                new ArrayCollection($this->randomItems($tags, 10)),
                $faker->boolean(90),
                new DateTimeImmutable(),
                new DateTimeImmutable(),
            );

            $blogs[] = $blog;

            $manager->persist($blog);
        }

        return $blogs;
    }

    private function createPosts(
        ObjectManager $manager,
        Generator $faker,
        array $blogs
    ): array {
        $posts = [];

        for ($i = 0; $i < 50; $i++) {

            $blog = $this->randomItem($blogs);

            $status = $this->randomPostStatus();

            $date = DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween('-1 year')
            );

            /** @var User $author */
            $author = $this->randomItem(
                $blog->authors()->toArray()
            );

            $post = new Post(
                Uuid::v4(),
                $faker->sentence(6),
                $faker->text(5000),
                $status,
                $status->isArchived()
                    ? $this->randomArchivedByRole()
                    : null,
                $author,
                $blog,
                $blog->category(),
                new ArrayCollection(
                    $this->randomItems(
                        $blog->tags()->toArray(),
                        4
                    )
                ),
                new ArrayCollection(),
                new ArrayCollection(),
                $date,
                $date
            );

            $posts[] = $post;

            $manager->persist($post);
        }

        return $posts;
    }

    private function createPostStars(
        ObjectManager $manager,
        array $posts,
        array $users
    ): void {

        foreach ($posts as $post) {

            foreach ($this->randomUsers($users) as $user) {

                $manager->persist(new PostStar(
                    Uuid::v4(),
                    $this->randomRating(),
                    $post,
                    $user,
                    new DateTimeImmutable(),
                    new DateTimeImmutable()
                ));
            }
        }
    }

    private function createComments(
        ObjectManager $manager,
        Generator $faker,
        array $posts
    ): array {
        $comments = [];

        foreach ($posts as $post) {

            if ($post->status()->isArchived()) {
                continue;
            }

            foreach (range(1, random_int(0, 60)) as $_) {

                /** @var User $author */
                $author = $this->randomItem(
                    $post->blog()->authors()->toArray()
                );

                $comment = new Comment(
                    Uuid::v4(),
                    $faker->text(1000),
                    new ArrayCollection(),
                    $this->randomCommentStatus(),
                    $author,
                    $post,
                    new DateTimeImmutable(),
                    new DateTimeImmutable()
                );

                $comments[] = $comment;

                $post->setComment($comment);

                $manager->persist($comment);
            }
        }

        return $comments;
    }

    private function createCommentVotes(
        ObjectManager $manager,
        array $comments,
        array $users
    ): void {

        foreach ($comments as $comment) {

            foreach ($this->randomUsers($users) as $user) {

                $manager->persist(new CommentVote(
                    Uuid::v4(),
                    $this->randomVote(),
                    $user,
                    $comment,
                    new DateTimeImmutable(),
                    new DateTimeImmutable()
                ));
            }
        }
    }

    private function randomPostStatus(): PostStatus
    {
        $roll = random_int(1, 100);

        return match (true) {
            $roll <= 10 => PostStatus::Archived,
            $roll <= 35 => PostStatus::Draft,
            default => PostStatus::Published,
        };
    }

    private function randomItem(array $items): mixed
    {
        return $items[array_rand($items)];
    }

    private function randomItems(array $items, int $max): array
    {
        $itemsMix = [];

        $roll = random_int(1, min($max, count($items)));

        for ($i = 0; $i < $roll; $i++) {
            $key = array_rand($items);

            $itemsMix[] = $items[$key];

            unset($items[$key]);
        }

        return $itemsMix;
    }

    private function randomArchivedByRole(): RoleUser
    {
        $roll = random_int(1, 100);

        return match (true) {
            $roll <= 10 => RoleUser::ROLE_ADMIN,
            $roll <= 35 => RoleUser::ROLE_MODERATOR,
            default => RoleUser::ROLE_AUTHOR,
        };
    }

    private function randomRating(): float
    {
        return random_int(2, 10) / 2;
    }

    private function randomCommentStatus(): CommentStatus
    {
        return random_int(1, 15) === 1
            ? CommentStatus::Archived
            : CommentStatus::Published;
    }

    private function randomUsers(array $users): array
    {
        shuffle($users);

        return array_slice(
            $users,
            0,
            random_int(0, count($users))
        );
    }

    private function randomVote(): CommentVoteEnum
    {
        $roll = random_int(1, 100);

        return match (true) {
            $roll <= 50 => CommentVoteEnum::NONE,
            $roll <= 85 => CommentVoteEnum::LIKE,
            default => CommentVoteEnum::UNLIKE,
        };
    }
}
