# Pint

## Check

```sh
ddev exec -d /var/www/html ./vendor/bin/pint --test \
    --config=/var/www/narsil-skills/pint.json \
    /var/www/html
```

## Fix

```sh
ddev exec -d /var/www/html ./vendor/bin/pint \
    --config=/var/www/narsil-skills/pint.json \
    /var/www/html
```
