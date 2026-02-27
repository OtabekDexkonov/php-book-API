<?php

declare(strict_types=1);

namespace App\Controller;

use ApiPlatform\Validator\ValidatorInterface;
use App\Component\User\UserFactory;
use App\Component\User\UserManager;
use App\Entity\User;
use http\Exception\RuntimeException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class UserCreateAction extends AbstractController
{

    public function __construct(
        private readonly UserFactory $userFactory,
        private readonly UserManager $userManager,
        private readonly ValidatorInterface $validator)
    {
    }

    public function __invoke(User $data): User
    {
        $existingUser = $this->userManager->findOneByEmail($data->getEmail());
        if (null !== $existingUser) {
            throw new RuntimeException("Bu email oldin ro'yxatdan o'tgan: " . $data->getEmail());
        }

        $this->validator->validate($data);
        $user = $this->userFactory->create(
            $data->getEmail(),
            $data->getPassword(),
            $data->getAge(),
            $data->getPhone(),
            $data->getGender()
        );
        $this->userManager->save($user, true);

        return $user;
    }
}
