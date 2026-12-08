<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Override;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class ChangePasswordVoter extends Voter
{
    public const CHANGE_PASSWORD = 'USER_CHANGE_PASSWORD';

	protected function supports(string $attribute, mixed $subject): bool
	{
		return self::CHANGE_PASSWORD === $attribute && $subject instanceof User;
	}

	#[Override]
	protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
	{
		$currentUser  = $token->getUser();

		if(!$currentUser  instanceof User || !in_array('ROLE_ADMIN', $currentUser ->getRoles(), true)){
			return false;
		}

		if ($currentUser->getId() === $subject->getId()){
			return true;
		}

		return !in_array('ROLE_ADMIN', $subject->getRoles(), true);
	}
}
