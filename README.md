# LAMP Stack DevOps Project

  Provisioning a complete **LAMP stack** (Linux, Apache, MySQL, PHP) two ways — a **Bash script** and an
  **Ansible playbook** — to show the difference between scripting a server and declaring one.

  ---

  ## Why two approaches?

  Both end with a working web server, but they get there differently, and that difference is the point of the
  project.

  | | Bash script | Ansible playbook |
  |---|---|---|
  | Style | **Imperative** — do these steps in this order | **Declarative** — this is the end state |
  | Run it twice | May fail or duplicate work | Same result, safely (idempotent) |
  | Scales to 50 servers | Copy the script to each and hope | Add them to the inventory |
  | Needs installing | Nothing — bash is already there | Ansible on the control machine |

  **Idempotence** is the idea worth taking away. `apt install apache2` in a script runs every time; Ansible's
  `apt: state=present` checks first and does nothing if Apache is already there. That's what makes a playbook
  safe to re-run on a live server — and it's why configuration management replaced setup scripts at scale.

  ## Tech stack

  - **Ubuntu Linux** on **AWS EC2**
  - **Apache** web server
  - **MySQL** database
  - **PHP** with `mysqli`
  - **Bash** scripting
  - **Ansible** for configuration management

  ---

  ## What gets provisioned

  The playbook works through seven stages:

  1. Update and upgrade apt packages
  2. Install Apache, start it, enable it at boot
  3. Install MySQL, start it, enable it at boot
  4. Install PHP with `libapache2-mod-php` and `php-mysql`, then restart Apache
  5. Create the application database and a dedicated user with privileges on it
  6. Verify both services are running
  7. Print a summary

  Step 5 creates a **dedicated database user** rather than using `root`. If the web app is ever compromised, the
  attacker inherits only that user's access — one database — instead of the whole server's MySQL instance.

  ---

  ## Running it

  ### Prerequisites

  - Ubuntu 20.04 or newer (an EC2 instance, VM, or WSL)
  - `sudo` access
  - Ansible, for the playbook route: `sudo apt install ansible`

  ### Option 1 — Bash

  ```bash
  git clone https://github.com/gollareshma/lamp-stack-devops-project.git
  cd lamp-stack-devops-project
  bash lamp-setup.sh
  ```

  ### Option 2 — Ansible

  ```bash
  ansible-playbook -i inventory.ini lamp-playbook.yml --ask-become-pass
  ```

  `inventory.ini` currently targets the local machine:

  ```ini
  [webservers]
  localhost ansible_connection=local
  ```

  To provision a **remote** EC2 instance instead, replace that with the host and key:

  ```ini
  [webservers]
  web1 ansible_host=YOUR_EC2_IP ansible_user=ubuntu ansible_ssh_private_key_file=~/your-key.pem
  ```

  and remove `connection: local` from the playbook's header — otherwise it runs against the control machine no
  matter what the inventory says.

  ### Verify

  ```
  http://YOUR_SERVER_IP/          # dashboard
  http://YOUR_SERVER_IP/dbtest.php  # database connectivity check
  ```

  ---

  ## Configuration

  Database name and user are set in `vars:` at the top of `lamp-playbook.yml`. The **password is asked for when
  you run it**, so it is never stored in the file.

  > 🔒 **Why the password isn't in the playbook.** A credential committed to a repository is readable by anyone
  who can see the repo, and editing it out later doesn't help — it stays in git history. Prompting keeps it out
  entirely:
  >
  > ```yaml
  > vars_prompt:
  >   - name: mysql_password
  >     prompt: "MySQL password"
  >     private: yes
  > ```
  >
  > or encrypt it with **Ansible Vault**:
  >
  > ```bash
  > ansible-vault encrypt_string 'your-password' --name 'mysql_password'
  > ansible-playbook -i inventory.ini lamp-playbook.yml --ask-vault-pass
  > ```
  >
  > The same applies to the PHP files, which connect using those credentials — read them from the environment
  rather than hardcoding them.

  ---

  ## Project files

  | File | Purpose |
  |---|---|
  | `lamp-setup.sh` | Bash provisioning script |
  | `lamp-playbook.yml` | Ansible playbook — the same result, declaratively |
  | `inventory.ini` | Ansible inventory (hosts to configure) |
  | `index.php` | Dashboard page showing live server data |
  | `dbtest.php` | Verifies PHP can reach MySQL and reads the `server_info` table |

  ---

  ## What I learned

  - Provisioning and securing an **AWS EC2** instance
  - Configuring **Apache** to serve PHP
  - Creating databases and scoped users in **MySQL**
  - Connecting PHP to MySQL with `mysqli`
  - Automating a build-out with **Bash**
  - Writing **idempotent** Ansible playbooks, and why that property matters
  - Keeping credentials out of version control

  ---

  ## Author

  **Golla Reshma** — B.Tech (CSE — AI & ML)
  Aspiring MLOps Engineer · [github.com/gollareshma](https://github.com/gollareshma)
