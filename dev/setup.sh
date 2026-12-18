#!/bin/sh
# First-run setup for the local dev WordPress (run via the wpcli service).
set -e
cd /var/www/html

if ! wp core is-installed 2>/dev/null; then
  wp core install \
    --url="http://localhost:8080" \
    --title="Pine Liquors & Spirits" \
    --admin_user=admin \
    --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email=admin@example.test \
    --skip-email
fi

wp option update blogdescription "Liquor store in Pine, Colorado"
wp option update timezone_string "America/Denver"
wp rewrite structure '/%postname%/' --hard
wp theme activate pine-liquors

# A sample inner page so page.php/singular.php can be checked.
if ! wp post list --post_type=page --name=about --format=ids | grep -q .; then
  wp post create --post_type=page --post_status=publish --post_title="About the store" \
    --post_name=about \
    --post_content="<!-- wp:paragraph --><p>Pine Liquors &amp; Spirits is a family-run store on US Hwy 285 in Pine, Colorado.</p><!-- /wp:paragraph --><!-- wp:heading --><h2>Special orders</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Looking for a bottle we don't stock? Ask at the counter and we'll do our best to get it in.</p><!-- /wp:paragraph -->"
fi

wp theme list
echo "Local site ready: http://localhost:8080"
