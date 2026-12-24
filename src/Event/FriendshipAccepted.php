<?php

declare(strict_types=1);

namespace forumaker\Friendship\Event;

use Flarum\User\User;

final readonly class FriendshipAccepted
{
    public function __construct(
        public User $sender,
        public User $recipient,
    ) {
    }
}
