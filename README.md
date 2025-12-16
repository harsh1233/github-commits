# GitHub Commits Weekly Report (Laravel)

This project is a small Laravel application created as part of a technical interview assignment.

The application fetches commit data from the GitHub REST API for a given public repository and returns the commits grouped by calendar week in JSON format.

The main goal of this task was to build a clean and working solution within the given 2-hour time limit.

The application exposes a single endpoint in the following format:

GET /{user}/{repository}

Example request:

curl "http://localhost:8000/facebook/react?since=2024-01-01&until=2024-02-01"

The endpoint accepts two optional query parameters:
- since: start date (ISO format). Defaults to 4 weeks ago if not provided.
- until: end date (ISO format). Defaults to today if not provided.

The response is returned as JSON and grouped by calendar week. Each entry contains the week number, the total number of commits in that week, and the list of commit objects returned by the GitHub API.

Example response structure:

[
  {
    "week": 5,
    "count": 53,
    "commits": [ ... ]
  }
]

Commit counts depend on real GitHub data and may vary based on repository activity and selected date range.

Implementation details:
- Laravel is used as the framework
- GitHub API calls are handled using Laravel’s HTTP client
- API logic is separated into a service class to keep the controller clean and testable
- Carbon is used for date handling and calendar week calculation
- Basic error handling is included for invalid repositories

Testing:
A feature test is included to verify the endpoint response, JSON structure, support for query parameters, and error handling.

Tests can be run using:
php artisan test

Running the project locally:
composer install
php artisan serve

The application will be available at:
http://127.0.0.1:8000

Due to the 2-hour time constraint, the following improvements were intentionally not implemented:
- Pagination handling for repositories with large commit histories
- GitHub API rate-limit handling and retries
- Caching (e.g., Redis) to reduce repeated API calls

These improvements can be added easily if the scope of the project is extended.
