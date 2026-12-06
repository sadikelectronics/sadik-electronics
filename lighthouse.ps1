param(
  [string]$Category = "",
  [string]$Product = ""
)

$base = "http://localhost:8000"
$urls = @("$base/", "$base/cart")
if ($Category) { $urls += "$base/$Category" }
if ($Product)  { $urls += "$base/$Product" }

New-Item -ItemType Directory -Force -Path lh | Out-Null

foreach ($u in $urls) {
  $name = ($u -replace 'https?://', '' -replace '[^a-zA-Z0-9]', '_')
  $out = "lh\$name.json"
  npx lighthouse $u --quiet --output=json --output-path=$out `
    --only-categories=performance,accessibility,best-practices,seo `
    --chrome-flags="--headless"

  $r = Get-Content $out -Raw | ConvertFrom-Json
  $c = $r.categories
  "`n=== $u"
  "Perf {0}  A11y {1}  BestPractice {2}  SEO {3}" -f ($c.performance.score*100), ($c.accessibility.score*100), ($c.'best-practices'.score*100), ($c.seo.score*100)
  "LCP {0}  CLS {1}  TBT {2}  FCP {3}" -f $r.audits.'largest-contentful-paint'.displayValue, $r.audits.'cumulative-layout-shift'.displayValue, $r.audits.'total-blocking-time'.displayValue, $r.audits.'first-contentful-paint'.displayValue
  "Top issues:"
  $r.audits.PSObject.Properties.Value |
    Where-Object { $_.score -ne $null -and $_.score -lt 0.9 -and $_.scoreDisplayMode -ne 'notApplicable' } |
    Sort-Object score | Select-Object -First 8 |
    ForEach-Object { "  - {0}: {1}" -f $_.title, $_.displayValue }
}
