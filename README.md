# GitHub Commits Weekly Report (Laravel)

This is a small Laravel application built as part of a technical interview task.

The app fetches commits from the GitHub REST API for a public repository and returns them grouped by calendar week in JSON format.

The main focus was to deliver a clean and working solution within the given 2-hour time limit.

## Endpoint

GET /{user}/{repository}

Example:
curl "http://localhost:8000/facebook/react?since=2024-01-01&until=2024-02-01"

The endpoint supports two optional query parameters:
- since (start date, ISO format – defaults to 4 weeks ago)
- until (end date, ISO format – defaults to today)

## Response

The response is a JSON array grouped by week, where each item contains the week number, total commit count, and the list of commit objects returned by GitHub.

Example:
[
  {
    "week": 5,
    "count": 53,
    "commits": [ ... ]
  }
]

Commit counts depend on real GitHub data and may vary based on repository activity and date range.

## Notes

- Built using Laravel
- GitHub API access is handled using Laravel’s HTTP client
- API logic is kept in a service class to keep the controller simple
- Carbon is used for date handling and week calculation
- A basic feature test is included to validate the endpoint

Tests can be run using:
php artisan test

## Running locally

composer install  
php artisan serve  

App will be available at:
http://127.0.0.1:8000

## Possible Improvements

Due to the 2-hour time constraint, the following were not implemented:
- Pagination for large commit histories
- GitHub API rate-limit handling
- Caching (e.g. Redis)

These can be added if the scope is extended.
