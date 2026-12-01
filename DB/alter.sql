
INSERT INTO school_permissions (
        role_id,
        school_id,
        can_add,
        can_view,
        can_edit,
        can_delete,
        created_at
    )
    SELECT
        new_role_id,
        s.school_id,
        0,
        1,
        0,
        0,
        NOW()
    FROM school s;