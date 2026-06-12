<?php
// core/DbOperation.php

class DbOperation
{
    public function getUserById(int $userId)
    {
        return DB::row(
            "SELECT user_id, title, first_name, middle_name, last_name,
                    date_of_birth, mobile_no, email, email_verified,
                    profile_image, is_active, added_date
             FROM user_master
             WHERE user_id = $userId "
        );
    }

    public function isMobileTaken(string $mobile, int $excludeUserId): bool
    {
        $row = DB::row(
            "SELECT user_id FROM user_master WHERE mobile_no = $1 AND user_id != $2",
            [$mobile, $excludeUserId]
        );
        return (bool)$row;
    }

    /**
     * Updates a user's profile.
     *
     * Returns an array with a 'Flag':
     *   'U' - updated successfully (includes 'data' => fresh row)
     *   'E' - mobile number already used by another account (includes 'field')
     *   'N' - user not found
     */
    public function updateUserProfile(
        int $userId,
        string $title,
        string $firstName,
        ?string $middleName,
        string $lastName,
        string $dob,
        string $mobile,
        ?string $profileImage,
        int $updatedBy
    ): array {
        $existing = $this->getUserById($userId);
        if (!$existing) {
            return ['Flag' => 'N'];
        }

        if ($this->isMobileTaken($mobile, $userId)) {
            return ['Flag' => 'E', 'field' => 'mobile_no'];
        }

        DB::query(
            "UPDATE user_master SET
                title         = :title,
                first_name    = :first_name,
                middle_name   = :middle_name,
                last_name     = :last_name,
                date_of_birth = :date_of_birth,
                mobile_no     = :mobile_no,
                profile_image = :profile_image,
                updated_by    = :updated_by,
                updated_date  = NOW()
             WHERE user_id = :user_id",
            [
                'title'         => $title,
                'first_name'    => $firstName,
                'middle_name'   => $middleName,
                'last_name'     => $lastName,
                'date_of_birth' => $dob,
                'mobile_no'     => $mobile,
                'profile_image' => $profileImage,
                'updated_by'    => $updatedBy,
                'user_id'       => $userId,
            ]
        );

        return ['Flag' => 'U', 'data' => $this->getUserById($userId)];
    }
}