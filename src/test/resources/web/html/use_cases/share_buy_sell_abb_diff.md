# Differences of share_buy_sell_abb_no_js.html to share_buy_sell_abb_sample.html

Change the generated page share_buy_sell_abb_no_js.html so that it shows what the hand made sample share_buy_sell_abb_sample.html shows: add what is missing, correct what differs and remove what only the generated page has, unless the sample lacks it by mistake. A number can differ for a good reason, because the sample calculates its numbers with its own script, so check the value or the formula before changing it. Fix a finding in the use case json or in the calculator renderer, never in the sample or in the generated snapshot.

## Missing in the generated page (4)

- button: Consensus
- button: Bull: supercycle
- button: Bear: reversion
- button: Cash flow only

## Different (55)

- field: Share price, tag: the sample shows "measured 28.10.2026" and the generated page ""
- field: Share price, unit: the sample shows "CHF" and the generated page ""
- field: Share price, value: the sample shows "72.88" and the generated page ""
- field: Earnings per share 2027 (estimate), unit: the sample shows "USD" and the generated page "$"
- field: Fair price-earnings ratio, unit: the sample shows "x" and the generated page ""
- field: Free cash flow 2026, unit: the sample shows "billion USD" and the generated page "$"
- field: Cash flow growth over the next ten years, unit: the sample shows "%/a" and the generated page "%"
- field: Cash flow growth over the next ten years, value: the sample shows "8" and the generated page "11"
- field: Required return (discount rate), unit: the sample shows "%/a" and the generated page "%"
- field: Fair EV/EBITA multiple, unit: the sample shows "x" and the generated page ""
- field: Earnings per share 2026 (estimate), unit: the sample shows "USD" and the generated page "$"
- field: Earnings per share, last twelve months, tag: the sample shows "measured" and the generated page ""
- field: Earnings per share, last twelve months, unit: the sample shows "USD" and the generated page ""
- field: Earnings per share, last twelve months, value: the sample shows "2.76" and the generated page ""
- field: Dividend per share, tag: the sample shows "measured" and the generated page ""
- field: Dividend per share, unit: the sample shows "CHF" and the generated page ""
- field: Dividend per share, value: the sample shows "0.94" and the generated page ""
- field: Dividend growth, perpetual, unit: the sample shows "%/a" and the generated page "%"
- field: Years of explicit cash flow growth, unit: the sample shows "a" and the generated page ""
- field: Years of explicit cash flow growth, hint: the sample shows "" and the generated page "the sum over the years t = 1 to 10 of ((1 + 0.08) / (1 + 0.08)) to the power of t: with a growth equal to the required return every year's cash flow has the present value of the first year's, so the factor is the number of years; needs a power, so stored as a modelled value"
- field: Terminal growth after that, unit: the sample shows "%/a" and the generated page ""
- field: Terminal growth after that, value: the sample shows "2.5" and the generated page "18.636364"
- field: Operational EBITA 2026, unit: the sample shows "billion USD" and the generated page "$"
- field: Net debt, unit: the sample shows "billion USD" and the generated page "$"
- field: Shares outstanding, unit: the sample shows "billion" and the generated page ""
- field: US dollar in Swiss francs, unit: the sample shows "CHF/USD" and the generated page "CHF per USD"
- field: US dollar in Swiss francs, value: the sample shows "0.83" and the generated page "0.9"
- field: Weight: earnings multiple, hint: the sample shows "" and the generated page "the weight of the earnings multiple in the weighted target price"
- field: Weight: discounted cash flow, hint: the sample shows "" and the generated page "the weight of the discounted cash flow in the weighted target price"
- field: Weight: enterprise value multiple, hint: the sample shows "" and the generated page "the weight of the enterprise value multiple in the weighted target price"
- verdict: Hold - the target is within your margin of safety of the price, text: the sample shows "Hold - the target is within your margin of safety of the price | The weighted target price is 67 CHF against a price of 72.88 CHF, a difference of -8 %: less than the margin of safety of 10 % you require, so the key figures neither call for buying nor for selling. The expected return is about -1.5 % a year including the dividend. Buy below 61 CHF, sell above 74 CHF - or change the assumptions that move the target most: the fair P/E, the cash flow growth and the required return. | target below price: sell | -30 ... 0 ... +30 % upside | target above price: buy | The target price is the weighted result of five valuation methods under your assumptions; buy and sell need the margin of safety you set, everything in between is hold. This is a model of the key figures, not investment advice, and it knows nothing about your portfolio, taxes or horizon." and the generated page "Hold - the target is within your margin of safety of the price | The weighted target price is {target} CHF against a price of {price} CHF, a difference of {upside} %: less than the margin of safety of {margin} % you require, so the key figures neither call for buying nor for selling. The expected return is about {expected return} % a year including the dividend. Buy below {buy threshold} CHF, sell above {sell threshold} CHF - or change the assumptions that move the target most: the fair P/E, the cash flow growth and the required return. | The target price is the weighted result of five valuation methods under your assumptions; buy and sell need the margin of safety you set, everything in between is hold. This is a model of the key figures, not investment advice, and it knows nothing about your portfolio, taxes or horizon."
- row: Target price by method / Earnings multiple, sub text: the sample shows "3.11 CHF x 22.0" and the generated page ""
- row: Target price by method / Earnings multiple, cells: the sample shows "68.47 CHF | 30 % | -6.0 %" and the generated page "74.3 CHF | 30 % | -6.04 %"
- row: Target price by method / Discounted cash flow, sub text: the sample shows "2.30 CHF free cash flow per share, 8.0 % for 10 years, then 2.50 %, at 8.0 %" and the generated page ""
- row: Target price by method / Discounted cash flow, cells: the sample shows "65.12 CHF | 30 % | -10.6 %" and the generated page "70.6 CHF | 30 % | -10.65 %"
- row: Target price by method / Enterprise value multiple, sub text: the sample shows "8.3 billion USD x 18.0 minus 1.33 billion net debt" and the generated page "8.30 $ billion USD x 18.0 minus 1.33 $ billion net debt"
- row: Target price by method / Enterprise value multiple, cells: the sample shows "67.97 CHF | 20 % | -6.7 %" and the generated page "73.7 CHF | 20 % | -6.73 %"
- row: Target price by method / Dividend discount, cells: the sample shows "32.90 CHF | 5 % | -54.9 %" and the generated page "32.9 CHF | 5 % | -54.86 %"
- row: Target price by method / Analyst consensus, cells: the sample shows "77.00 CHF | 15 % | +5.7 %" and the generated page "5.65 % |  | +5.65 %"
- row: Target price by method / Weighted target price, cells: the sample shows "66.87 CHF | 100 % | -8.2 %" and the generated page "66.9 CHF |  | "
- row: Target price by method / Expected annual return, sub text: the sample shows "price to target over 3 years, plus 1.29 % dividend yield" and the generated page "price to target over 3.0 a years, plus 1.59 % % dividend yield"
- row: Target price by method / Expected annual return, cells: the sample shows "-1.5 %/a |  | " and the generated page "-1.54 % |  | "
- row: Target price by method / Buy below / sell above, sub text: the sample shows "the prices at which the verdict flips, with your margin of safety" and the generated page "the prices at which the verdict flips, with your margin of safety; the buy threshold in the target column, the sell threshold in the vs. price column"
- row: Target price by method / Buy below / sell above, cells: the sample shows "60.79 CHF |  | 74.30 CHF" and the generated page "60.8 CHF |  | "
- row: Key figures at the current price / Price-earnings ratio, last twelve months, cells: the sample shows "31.8 x |  | " and the generated page "31.81 |  | "
- row: Key figures at the current price / Price-earnings ratio on 2027 estimate, cells: the sample shows "23.4 x |  | +1.4 x vs. fair" and the generated page "23.42 |  | "
- row: Key figures at the current price / PEG ratio, sub text: the sample shows "forward P/E divided by 11.9 % earnings growth 2026 to 2027" and the generated page "forward P/E divided by 11.94 % % earnings growth 2026 to 2027"
- row: Key figures at the current price / EV/EBITA 2026, cells: the sample shows "19.3 x |  | +1.3 x vs. fair" and the generated page "17.80 |  | "
- row: Key figures at the current price / Market capitalisation, cells: the sample shows "131.8 billion CHF |  | " and the generated page "131.8 CHF |  | "
- row: Key figures at the current price / Net debt per share, cells: the sample shows "0.61 CHF |  | " and the generated page "0.7 CHF |  | "
- row: Fair P/E / 16 x, cells: the sample shows "59 (-18 %) | 61 (-16 %) | 63 (-13 %)" and the generated page "63 (-0.08) | 65 (-0.08) | 67 (-0.08)"
- row: Fair P/E / 19 x, cells: the sample shows "62 (-15 %) | 64 (-12 %) | 66 (-9 %)" and the generated page "66 (-0.08) | 68 (-0.08) | 71 (-0.08)"
- row: Fair P/E / 22 x, cells: the sample shows "64 (-12 %) | 67 (-8 %) | 69 (-5 %)" and the generated page "69 (-0.08) | 71 (-0.08) | 74 (-0.08)"
- row: Fair P/E / 25 x, cells: the sample shows "67 (-8 %) | 70 (-4 %) | 72 (-1 %)" and the generated page "71 (-0.08) | 74 (-0.08) | 77 (-0.08)"
- row: Fair P/E / 28 x, cells: the sample shows "69 (-5 %) | 72 (-1 %) | 76 (+4 %)" and the generated page "74 (-0.08) | 77 (-0.08) | 81 (-0.08)"

## Only in the generated page (5)

- field: ABB EPS 2027 estimate
- field: ABB guidance free cash flow
- field: ABB share analyst consensus target price
- button: Save
- list item: bank reporting bank leu client xy

## Different order (0)
