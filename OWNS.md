# What this package owns

The connection to NewsData, the outside service that gives us news stories.

- `https://newsdata.io/api/1/`: the address its requests go to; only this package sends them.

## How to call it

- Call `hexa_package_newsdata\Services\NewsDataService`: news stories from NewsData.
