# Development Branch

This is the `development` branch of the **Simple Pet Store** project.

## Purpose

This branch serves as the main integration branch for ongoing development work and new feature additions. All new features and improvements should be developed here before being merged into the `main` branch.

## Branching Strategy

- **`main`** — Stable, production-ready code
- **`development`** — Active development and feature integration
- **`feature/*`** — Individual feature branches (merged into `development`)

## Getting Started

1. Clone the repository:
   ```bash
   git clone https://github.com/josuaa22/simplepetstore.git
   cd simplepetstore
   ```

2. Switch to the development branch:
   ```bash
   git checkout development
   ```

3. Install dependencies:
   ```bash
   composer install
   ```

4. Copy the environment file and configure it:
   ```bash
   cp env .env
   ```

5. Start development!

## Tech Stack

- **Backend**: PHP 8.1+ with CodeIgniter 4
- **Frontend**: HTML, CSS, JavaScript
- **Database**: MySQL (via CodeIgniter's database layer)
- **Testing**: PHPUnit
