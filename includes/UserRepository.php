<?php
// Contract the app depends on. Add a PdoUserRepository later (MySQL) and
// return it from get_user_repository(); nothing else needs to change.
interface UserRepository {
  public function usernameExists(string $username): bool;
  public function create(array $user): array;
}

class StubUserRepository implements UserRepository {
  public function usernameExists(string $username): bool { return false; }
  public function create(array $user): array {
    unset($user['password_hash']);
    return $user + ['id' => 0, 'stored' => false]; // nothing is persisted yet
  }
}

function get_user_repository(): UserRepository {
  return new StubUserRepository(); // TODO: return new PdoUserRepository($pdo);
}
