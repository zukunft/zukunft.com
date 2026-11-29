# Differences of portfolio_split_calculator_js.html#add_child to portfolio_split_calculator_sample.html#add_child

Change the generated page portfolio_split_calculator_js.html#add_child so that it shows what the hand made sample portfolio_split_calculator_sample.html#add_child shows: add what is missing, correct what differs and remove what only the generated page has, unless the sample lacks it by mistake. A number can differ for a good reason, because the sample calculates its numbers with its own script, so check the value or the formula before changing it. Fix a finding in the use case json or in the calculator renderer, never in the sample or in the generated snapshot.

## Missing in the generated page (1)

- warning: Weights differ, so every child is rounded on its own deviation.

## Different (60)

- field: Target weight first child, value: the sample shows "35" and the generated page "23"
- field: Target weight second child, value: the sample shows "35" and the generated page "23"
- field: Target weight third child, value: the sample shows "30" and the generated page "23"
- field: Target weight parent, value: the sample shows "0 %" and the generated page "31 %"
- row: Target / Target weight, cells: the sample shows "0.0 % | 35.0 % | 35.0 % | 30.0 % | 100.0 %" and the generated page "31.0 % | 23.0 % | 23.0 % | 23.0 % | 100.0 %"
- row: Target / Target value, cells: the sample shows "0 | 6'863'815 | 6'863'815 | 5'883'270 | 19'610'900" and the generated page "6'079'379 | 4'510'507 | 4'510'507 | 4'510'507 | 19'610'900"
- row: Realised / Stocks, cells: the sample shows "416'934 | 3'210'508 | 3'210'508 | 2'930'550 | 9'768'500" and the generated page "3'043'349 | 2'241'717 | 2'241'717 | 2'241'717 | 9'768'500"
- row: Realised / Bonds, cells: the sample shows "207'377 | 1'997'886 | 1'997'886 | 1'801'350 | 6'004'500" and the generated page "1'846'320 | 1'386'060 | 1'386'060 | 1'386'060 | 6'004'500"
- row: Realised / Cash, cells: the sample shows "127'930 | 1'279'300 | 1'279'300 | 1'151'370 | 3'837'900" and the generated page "1'189'710 | 882'730 | 882'730 | 882'730 | 3'837'900"
- row: Realised / Portfolio value, cells: the sample shows "752'241 | 6'487'694 | 6'487'694 | 5'883'270 | 19'610'900" and the generated page "6'079'379 | 4'510'507 | 4'510'507 | 4'510'507 | 19'610'900"
- row: Realised / Realised weight, cells: the sample shows "3.836 % | 33.082 % | 33.082 % | 30.000 % | " and the generated page "31.000 % | 23.000 % | 23.000 % | 23.000 % | "
- row: Realised / Deviation from target, cells: the sample shows "+752'241.24 | -376'120.62 | -376'120.62 | 0.00 | 0.00" and the generated page "0.00 | 0.00 | 0.00 | 0.00 | 0.00"
- row: Value / LISN share, first child portfolio, cells: the sample shows "9 | 13 | differs" and the generated page "9 | 12 | differs"
- row: Value / LISN share, parent portfolio, cells: the sample shows "22 | 2 | differs" and the generated page "22 | 4 | differs"
- row: Value / LISN share, second child portfolio, cells: the sample shows "9 | 13 | differs" and the generated page "9 | 12 | differs"
- row: Value / LISP share, first child portfolio, cells: the sample shows "4 | 3 | differs" and the generated page "4 | 2 | differs"
- row: Value / LISP share, parent portfolio, cells: the sample shows "2 | 1 | differs" and the generated page "2 | 4 | differs"
- row: Value / LISP share, second child portfolio, cells: the sample shows "4 | 3 | differs" and the generated page "4 | 2 | differs"
- row: # / 1, cells: the sample shows "LISP Lindt & Sprüngli AG (PS) | 10 shares | 117'000.00 | 3.500 | 3 | 3 | 3 | 1 | -58'500.00" and the generated page "LISP Lindt & Sprüngli AG (PS) | 10 shares | 117'000.00 | 2.300 | 2 | 2 | 2 | 4 | -35'100.00"
- row: # / 2, cells: the sample shows "LISN Lindt & Sprüngli AG (registered) | 40 shares | 11'000.00 | 19.318 | 13 | 13 | 12 | 2 | -69'500.00" and the generated page "LISN Lindt & Sprüngli AG (registered) | 40 shares | 11'000.00 | 12.391 | 12 | 12 | 12 | 4 | -4'300.00"
- row: # / 3, cells: the sample shows "ConfedBond30 Swiss Confederation 1.25% 2030 | 1'500'000 CHF | 5'025.00 | 594'154.229 | 500'000 | 500'000 | 450'000 | 50'000 | -94'625.00" and the generated page "ConfedBond30 Swiss Confederation 1.25% 2030 | 1'500'000 CHF | 5'025.00 | 349'278.607 | 350'000 | 350'000 | 350'000 | 450'000 | +725.00"
- row: # / 4, cells: the sample shows "NestleBond27 Nestlé Holdings 0.875% 2027 | 1'500'000 CHF | 4'990.00 | 619'814.629 | 500'000 | 500'000 | 450'000 | 50'000 | -119'575.00" and the generated page "NestleBond27 Nestlé Holdings 0.875% 2027 | 1'500'000 CHF | 4'990.00 | 344'273.547 | 345'000 | 345'000 | 345'000 | 465'000 | +725.00"
- row: # / 5, cells: the sample shows "RocheBond28 Roche Holdings 1.0% 2028 | 1'000'000 CHF | 4'950.00 | 470'782.828 | 330'000 | 330'000 | 300'000 | 40'000 | -139'375.00" and the generated page "RocheBond28 Roche Holdings 1.0% 2028 | 1'000'000 CHF | 4'950.00 | 229'267.677 | 230'000 | 230'000 | 230'000 | 310'000 | +725.00"
- row: # / 6, cells: the sample shows "GIVN Givaudan SA | 100 shares | 3'700.00 | 72.669 | 33 | 33 | 30 | 4 | -146'775.00" and the generated page "GIVN Givaudan SA | 100 shares | 3'700.00 | 22.804 | 23 | 23 | 23 | 31 | +725.00"
- row: # / 7, cells: the sample shows "PGHN Partners Group Holding AG | 250 shares | 1'200.00 | 209.813 | 83 | 83 | 75 | 9 | -152'175.00" and the generated page "PGHN Partners Group Holding AG | 250 shares | 1'200.00 | 56.896 | 57 | 57 | 57 | 79 | +125.00"
- row: # / 8, cells: the sample shows "BundDE30 Bund 0% 2030 | 1'000'000 EUR | 940.80 | 511'750.638 | 333'000 | 333'000 | 300'000 | 34'000 | -168'168.60" and the generated page "BundDE30 Bund 0% 2030 | 1'000'000 EUR | 940.80 | 229'867.134 | 230'000 | 230'000 | 230'000 | 310'000 | +125.00"
- row: # / 9, cells: the sample shows "TreasuryUS27 US Treasury 2.5% 2027 | 1'200'000 USD | 891.00 | 608'741.414 | 400'000 | 400'000 | 360'000 | 40'000 | -185'988.60" and the generated page "TreasuryUS27 US Treasury 2.5% 2027 | 1'200'000 USD | 891.00 | 275'859.708 | 276'000 | 276'000 | 276'000 | 372'000 | +125.00"
- row: # / 10, cells: the sample shows "GEBN Geberit AG | 500 shares | 590.00 | 490.235 | 166 | 166 | 150 | 18 | -191'298.60" and the generated page "GEBN Geberit AG | 500 shares | 590.00 | 114.788 | 115 | 115 | 115 | 155 | +125.00"
- row: # / 11, cells: the sample shows "LONN Lonza Group AG | 600 shares | 530.00 | 570.941 | 200 | 200 | 180 | 20 | -196'598.60" and the generated page "LONN Lonza Group AG | 600 shares | 530.00 | 137.764 | 138 | 138 | 138 | 186 | +125.00"
- row: # / 12, cells: the sample shows "ZURN Zurich Insurance Group AG | 600 shares | 530.00 | 580.941 | 200 | 200 | 180 | 20 | -201'898.60" and the generated page "ZURN Zurich Insurance Group AG | 600 shares | 530.00 | 137.764 | 138 | 138 | 138 | 186 | +125.00"
- row: # / 13, cells: the sample shows "SCMN Swisscom AG | 600 shares | 530.00 | 590.941 | 200 | 200 | 180 | 20 | -207'198.60" and the generated page "SCMN Swisscom AG | 600 shares | 530.00 | 137.764 | 138 | 138 | 138 | 186 | +125.00"
- row: # / 14, cells: the sample shows "VACN VAT Group AG | 800 shares | 380.00 | 825.259 | 266 | 266 | 240 | 28 | -212'518.60" and the generated page "VACN VAT Group AG | 800 shares | 380.00 | 183.671 | 184 | 184 | 184 | 248 | +125.00"
- row: # / 15, cells: the sample shows "ROG Roche Holding AG | 2'000 shares | 240.00 | 1'585.494 | 666 | 666 | 600 | 68 | -220'678.60" and the generated page "ROG Roche Holding AG | 2'000 shares | 240.00 | 459.479 | 459 | 459 | 459 | 623 | -115.00"
- row: # / 16, cells: the sample shows "SOON Sonova Holding AG | 1'200 shares | 240.00 | 1'339.494 | 400 | 400 | 360 | 40 | -225'478.60" and the generated page "SOON Sonova Holding AG | 1'200 shares | 240.00 | 276.479 | 276 | 276 | 276 | 372 | -115.00"
- row: # / 17, cells: the sample shows "SCHP Schindler Holding AG (PS) | 1'200 shares | 230.00 | 1'400.342 | 400 | 400 | 360 | 40 | -230'078.60" and the generated page "SCHP Schindler Holding AG (PS) | 1'200 shares | 230.00 | 276.500 | 277 | 277 | 277 | 369 | +115.00"
- row: # / 18, cells: the sample shows "SIKA Sika AG | 1'300 shares | 220.00 | 1'500.812 | 433 | 433 | 390 | 44 | -234'918.60" and the generated page "SIKA Sika AG | 1'300 shares | 220.00 | 298.477 | 298 | 298 | 298 | 406 | -105.00"
- row: # / 19, cells: the sample shows "KNIN Kuehne + Nagel International AG | 1'300 shares | 220.00 | 1'522.812 | 433 | 433 | 390 | 44 | -239'758.60" and the generated page "KNIN Kuehne + Nagel International AG | 1'300 shares | 220.00 | 299.477 | 299 | 299 | 299 | 403 | -105.00"
- row: # / 20, cells: the sample shows "UHR The Swatch Group AG | 1'500 shares | 180.00 | 1'856.992 | 500 | 500 | 450 | 50 | -244'258.60" and the generated page "UHR The Swatch Group AG | 1'500 shares | 180.00 | 345.583 | 346 | 346 | 346 | 462 | +75.00"
- row: # / 21, cells: the sample shows "CFR Compagnie Financière Richemont SA | 2'000 shares | 130.00 | 2'578.912 | 666 | 666 | 600 | 68 | -248'678.60" and the generated page "CFR Compagnie Financière Richemont SA | 2'000 shares | 130.00 | 459.423 | 459 | 459 | 459 | 623 | -55.00"
- row: # / 22, cells: the sample shows "SREN Swiss Re AG | 2'000 shares | 130.00 | 2'612.912 | 666 | 666 | 600 | 68 | -253'098.60" and the generated page "SREN Swiss Re AG | 2'000 shares | 130.00 | 460.423 | 460 | 460 | 460 | 620 | -55.00"
- row: # / 23, cells: the sample shows "STMN Straumann Holding AG | 2'500 shares | 110.00 | 3'175.896 | 833 | 833 | 750 | 84 | -257'718.60" and the generated page "STMN Straumann Holding AG | 2'500 shares | 110.00 | 575.500 | 576 | 576 | 576 | 772 | +55.00"
- row: # / 24, cells: the sample shows "LOGN Logitech International SA | 3'000 shares | 90.00 | 3'913.540 | 1'000 | 1'000 | 900 | 100 | -262'218.60" and the generated page "LOGN Logitech International SA | 3'000 shares | 90.00 | 689.389 | 689 | 689 | 689 | 933 | -35.00"
- row: # / 25, cells: the sample shows "NOVN Novartis AG | 3'000 shares | 90.00 | 3'963.540 | 1'000 | 1'000 | 900 | 100 | -266'718.60" and the generated page "NOVN Novartis AG | 3'000 shares | 90.00 | 690.389 | 690 | 690 | 690 | 930 | -35.00"
- row: # / 26, cells: the sample shows "SGSN SGS SA | 3'000 shares | 87.00 | 4'115.731 | 1'000 | 1'000 | 900 | 100 | -271'068.60" and the generated page "SGSN SGS SA | 3'000 shares | 87.00 | 690.402 | 690 | 690 | 690 | 930 | -35.00"
- row: # / 27, cells: the sample shows "HOLN Holcim AG | 3'500 shares | 80.00 | 4'613.358 | 1'166 | 1'166 | 1'050 | 118 | -275'788.60" and the generated page "HOLN Holcim AG | 3'500 shares | 80.00 | 805.438 | 805 | 805 | 805 | 1'085 | -35.00"
- row: # / 28, cells: the sample shows "NESN Nestlé S.A. | 3'500 shares | 80.00 | 4'672.358 | 1'166 | 1'166 | 1'050 | 118 | -280'508.60" and the generated page "NESN Nestlé S.A. | 3'500 shares | 80.00 | 805.438 | 805 | 805 | 805 | 1'085 | -35.00"
- row: # / 29, cells: the sample shows "ALC Alcon AG | 3'500 shares | 75.00 | 4'965.115 | 1'166 | 1'166 | 1'050 | 118 | -284'933.60" and the generated page "ALC Alcon AG | 3'500 shares | 75.00 | 805.467 | 805 | 805 | 805 | 1'085 | -35.00"
- row: # / 30, cells: the sample shows "BAER Julius Bär Group AG | 4'500 shares | 60.00 | 6'323.893 | 1'500 | 1'500 | 1'350 | 150 | -289'433.60" and the generated page "BAER Julius Bär Group AG | 4'500 shares | 60.00 | 1'035.583 | 1'036 | 1'036 | 1'036 | 1'392 | +25.00"
- row: # / 31, cells: the sample shows "BANB Bachem Holding AG | 4'500 shares | 60.00 | 6'398.893 | 1'500 | 1'500 | 1'350 | 150 | -293'933.60" and the generated page "BANB Bachem Holding AG | 4'500 shares | 60.00 | 1'034.583 | 1'035 | 1'035 | 1'035 | 1'395 | +25.00"
- row: # / 32, cells: the sample shows "ABBN ABB Ltd | 5'500 shares | 50.00 | 7'803.672 | 1'833 | 1'833 | 1'650 | 184 | -298'533.60" and the generated page "ABBN ABB Ltd | 5'500 shares | 50.00 | 1'264.500 | 1'265 | 1'265 | 1'265 | 1'705 | +25.00"
- row: # / 33, cells: the sample shows "SDZ Sandoz Group AG | 7'000 shares | 38.00 | 10'306.147 | 2'333 | 2'333 | 2'100 | 234 | -302'979.60" and the generated page "SDZ Sandoz Group AG | 7'000 shares | 38.00 | 1'609.342 | 1'609 | 1'609 | 1'609 | 2'173 | -13.00"
- row: # / 34, cells: the sample shows "ADEN Adecco Group AG | 9'000 shares | 30.00 | 13'249.320 | 3'000 | 3'000 | 2'700 | 300 | -307'479.60" and the generated page "ADEN Adecco Group AG | 9'000 shares | 30.00 | 2'070.433 | 2'070 | 2'070 | 2'070 | 2'790 | -13.00"
- row: # / 35, cells: the sample shows "UBSG UBS Group AG | 10'000 shares | 28.00 | 14'481.414 | 3'333 | 3'333 | 3'000 | 334 | -312'155.60" and the generated page "UBSG UBS Group AG | 10'000 shares | 28.00 | 2'300.464 | 2'300 | 2'300 | 2'300 | 3'100 | -13.00"
- row: # / 36, cells: the sample shows "cash GBP Cash GBP | 200'000.00 GBP | 0.0113 | 346'243.894 | 66'666.66 | 66'666.66 | 60'000.00 | 6'666.68 | -315'922.27" and the generated page "cash GBP Cash GBP | 200'000.00 GBP | 0.0113 | 46'011.504 | 46'011.50 | 46'011.50 | 46'011.50 | 61'965.50 | -0.01"
- row: # / 37, cells: the sample shows "cash CHF Cash CHF | 1'000'000.00 CHF | 0.0100 | 665'922.274 | 333'333.33 | 333'333.33 | 300'000.00 | 33'333.34 | -332'588.94" and the generated page "cash CHF Cash CHF | 1'000'000.00 CHF | 0.0100 | 230'000.005 | 230'000.01 | 230'000.01 | 230'000.01 | 309'999.97 | +0.01"
- row: # / 38, cells: the sample shows "cash EUR Cash EUR | 1'800'000.00 EUR | 0.0098 | 969'376.474 | 600'000.00 | 600'000.00 | 540'000.00 | 60'000.00 | -361'988.94" and the generated page "cash EUR Cash EUR | 1'800'000.00 EUR | 0.0098 | 413'999.995 | 413'999.99 | 413'999.99 | 413'999.99 | 558'000.03 | 0.00"
- row: # / 39, cells: the sample shows "cash USD Cash USD | 500'000.00 USD | 0.0090 | 577'209.938 | 166'666.66 | 166'666.66 | 150'000.00 | 16'666.68 | -369'488.95" and the generated page "cash USD Cash USD | 500'000.00 USD | 0.0090 | 115'000.005 | 115'000.01 | 115'000.01 | 115'000.01 | 154'999.97 | 0.00"
- row: # / 40, cells: the sample shows "cash DKK Cash DKK | 1'000'000.00 DKK | 0.0013 | 3'183'504.219 | 333'333.33 | 333'333.33 | 300'000.00 | 33'333.34 | -371'662.28" and the generated page "cash DKK Cash DKK | 1'000'000.00 DKK | 0.0013 | 229'999.968 | 229'999.97 | 229'999.97 | 229'999.97 | 310'000.09 | 0.00"
- row: # / 41, cells: the sample shows "cash SEK Cash SEK | 1'000'000.00 SEK | 0.0009 | 4'597'568.960 | 333'333.33 | 333'333.33 | 300'000.00 | 33'333.34 | -373'120.62" and the generated page "cash SEK Cash SEK | 1'000'000.00 SEK | 0.0009 | 229'999.997 | 230'000.00 | 230'000.00 | 230'000.00 | 310'000.00 | 0.00"
- row: # / 42, cells: the sample shows "cash JPY Cash JPY | 30'000'000.00 JPY | 0.0001 | 72'686'769.599 | 10'000'000.00 | 10'000'000.00 | 9'000'000.00 | 1'000'000.00 | -376'120.62" and the generated page "cash JPY Cash JPY | 30'000'000.00 JPY | 0.0001 | 6'899'999.952 | 6'899'999.95 | 6'899'999.95 | 6'899'999.95 | 9'300'000.15 | 0.00"

## Only in the generated page (1)

- button: Save FX rates

## Different order (0)
