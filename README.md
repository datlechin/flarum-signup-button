# Signup Button

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-signup-button.svg)](https://packagist.org/packages/datlechin/flarum-signup-button) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-signup-button.svg)](https://packagist.org/packages/datlechin/flarum-signup-button)

A [Flarum](https://flarum.org) extension. Adds a Sign Up button to the index page for guests on phones.

![Sign Up button on a phone](screenshots/forum.png)

## Features

- Guests on phones get a Sign Up button above the discussion list. Larger screens already show Sign Up in the header.
- The button is only shown while sign up is open.
- For guests, the Start a Discussion button shows a log in icon, as it opens the log in modal.

## Installation

Requires Flarum 2.0.

```sh
composer require datlechin/flarum-signup-button:"*"
```

## Updating

```sh
composer update datlechin/flarum-signup-button:"*"
php flarum cache:clear
```

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-signup-button)
- [GitHub](https://github.com/datlechin/flarum-signup-button)
- [Discuss](https://discuss.flarum.org/d/29762)
