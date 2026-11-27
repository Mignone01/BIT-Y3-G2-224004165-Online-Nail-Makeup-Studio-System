USE nail_studio;

-- Run once on an existing installation. Existing appointments remain unlinked.
ALTER TABLE appointments
  ADD COLUMN client_user_id INT NULL AFTER client_phone,
  ADD CONSTRAINT fk_appt_client FOREIGN KEY (client_user_id)
    REFERENCES users(user_id) ON DELETE SET NULL;
