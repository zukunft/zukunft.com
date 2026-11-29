# Differences of share_buy_sell_abb_js.html#high to share_buy_sell_abb_sample.html#high

Change the generated page share_buy_sell_abb_js.html#high so that it shows what the hand made sample share_buy_sell_abb_sample.html#high shows: add what is missing, correct what differs and remove what only the generated page has, unless the sample lacks it by mistake. A number can differ for a good reason, because the sample calculates its numbers with its own script, so check the value or the formula before changing it. Fix a finding in the use case json or in the calculator renderer, never in the sample or in the generated snapshot.

## Missing in the generated page (0)

## Different (50)

- field: Share price, tag: the sample shows "measured 28.10.2026" and the generated page ""
- field: Share price, unit: the sample shows "CHF" and the generated page ""
- field: Fair price-earnings ratio, unit: the sample shows "x" and the generated page ""
- field: Free cash flow 2026, unit: the sample shows "billion USD" and the generated page "USD"
- field: Cash flow growth over the next ten years, unit: the sample shows "%/a" and the generated page "%"
- field: Required return (discount rate), unit: the sample shows "%/a" and the generated page "%"
- field: Fair EV/EBITA multiple, unit: the sample shows "x" and the generated page ""
- field: Earnings per share, last twelve months, tag: the sample shows "measured" and the generated page ""
- field: Earnings per share, last twelve months, unit: the sample shows "USD" and the generated page ""
- field: Dividend per share, tag: the sample shows "measured" and the generated page ""
- field: Dividend per share, unit: the sample shows "CHF" and the generated page ""
- field: Dividend growth, perpetual, unit: the sample shows "%/a" and the generated page "%"
- field: Years of explicit cash flow growth, unit: the sample shows "a" and the generated page ""
- field: Years of explicit cash flow growth, hint: the sample shows "" and the generated page "the sum over the years t = 1 to 10 of ((1 + 0.08) / (1 + 0.08)) to the power of t: with a growth equal to the required return every year's cash flow has the present value of the first year's, so the factor is the number of years; needs a power, so stored as a modelled value"
- field: Terminal growth after that, unit: the sample shows "%/a" and the generated page ""
- field: Operational EBITA 2026, unit: the sample shows "billion USD" and the generated page "USD"
- field: Net debt, unit: the sample shows "billion USD" and the generated page "USD"
- field: Shares outstanding, unit: the sample shows "billion" and the generated page ""
- field: US dollar in Swiss francs, unit: the sample shows "CHF/USD" and the generated page "CHF per USD"
- field: Weight: earnings multiple, hint: the sample shows "" and the generated page "the weight of the earnings multiple in the weighted target price"
- field: Weight: discounted cash flow, hint: the sample shows "" and the generated page "the weight of the discounted cash flow in the weighted target price"
- field: Weight: enterprise value multiple, hint: the sample shows "" and the generated page "the weight of the enterprise value multiple in the weighted target price"
- verdict: Hold - the target is within your margin of safety of the price, text: the sample shows "Hold - the target is within your margin of safety of the price | The weighted target price is 86 CHF against a price of 90.00 CHF, a difference of -5 %: less than the margin of safety of 15 % you require, so the key figures neither call for buying nor for selling. The expected return is about 0.2 % a year including the dividend. Buy below 74 CHF, sell above 101 CHF - or change the assumptions that move the target most: the fair P/E, the cash flow growth and the required return. | target below price: sell | -30 ... 0 ... +30 % upside | target above price: buy | The target price is the weighted result of five valuation methods under your assumptions; buy and sell need the margin of safety you set, everything in between is hold. This is a model of the key figures, not investment advice, and it knows nothing about your portfolio, taxes or horizon." and the generated page "Hold - the target is within your margin of safety of the price | The weighted target price is {target} CHF against a price of {price} CHF, a difference of {upside} %: less than the margin of safety of {margin} % you require, so the key figures neither call for buying nor for selling. The expected return is about {expected return} % a year including the dividend. Buy below {buy threshold} CHF, sell above {sell threshold} CHF - or change the assumptions that move the target most: the fair P/E, the cash flow growth and the required return. | The target price is the weighted result of five valuation methods under your assumptions; buy and sell need the margin of safety you set, everything in between is hold. This is a model of the key figures, not investment advice, and it knows nothing about your portfolio, taxes or horizon."
- row: Target price by method / Earnings multiple, sub text: the sample shows "3.78 CHF x 26.0" and the generated page ""
- row: Target price by method / Earnings multiple, cells: the sample shows "98.28 CHF | 40 % | +9.2 %" and the generated page "98.3 CHF | 40 % | -6.04 %"
- row: Target price by method / Discounted cash flow, sub text: the sample shows "2.92 CHF free cash flow per share, 11.0 % for 12 years, then 3.00 %, at 10.0 %" and the generated page ""
- row: Target price by method / Discounted cash flow, cells: the sample shows "83.58 CHF | 30 % | -7.1 %" and the generated page "42.3 CHF | 30 % | -11 %"
- row: Target price by method / Enterprise value multiple, sub text: the sample shows "9.5 billion USD x 21.0 minus 3.00 billion net debt" and the generated page "9.50 USD billion USD x 21.0 minus 3.0 USD billion net debt"
- row: Target price by method / Enterprise value multiple, cells: the sample shows "95.59 CHF | 10 % | +6.2 %" and the generated page "95.6 CHF | 10 % | -6.73 %"
- row: Target price by method / Dividend discount, cells: the sample shows "29.15 CHF | 10 % | -67.6 %" and the generated page "32.9 CHF | 10 % | -55 %"
- row: Target price by method / Analyst consensus, cells: the sample shows "88.00 CHF | 10 % | -2.2 %" and the generated page "5.65 % |  | +5.65 %"
- row: Target price by method / Weighted target price, cells: the sample shows "85.66 CHF | 100 % | -4.8 %" and the generated page "73.7 CHF |  | "
- row: Target price by method / Expected annual return, sub text: the sample shows "price to target over 5 years, plus 1.22 % dividend yield" and the generated page "price to target over 5.0 a years, plus 1.59 % % dividend yield"
- row: Target price by method / Expected annual return, cells: the sample shows "+0.2 %/a |  | " and the generated page "-1.54 % |  | "
- row: Target price by method / Buy below / sell above, sub text: the sample shows "the prices at which the verdict flips, with your margin of safety" and the generated page "the prices at which the verdict flips, with your margin of safety; the buy threshold in the target column, the sell threshold in the vs. price column"
- row: Target price by method / Buy below / sell above, cells: the sample shows "74.49 CHF |  | 100.78 CHF" and the generated page "64.1 CHF |  | "
- row: Key figures at the current price / Price-earnings ratio, last twelve months, cells: the sample shows "33.3 x |  | " and the generated page "31.81 |  | "
- row: Key figures at the current price / Price-earnings ratio on 2027 estimate, cells: the sample shows "23.8 x |  | -2.2 x vs. fair" and the generated page "23.42 |  | "
- row: Key figures at the current price / PEG ratio, sub text: the sample shows "forward P/E divided by 16.7 % earnings growth 2026 to 2027" and the generated page "forward P/E divided by 17 % % earnings growth 2026 to 2027"
- row: Key figures at the current price / PEG ratio, cells: the sample shows "1.43 |  | " and the generated page "1.40 |  | "
- row: Key figures at the current price / EV/EBITA 2026, cells: the sample shows "19.8 x |  | -1.2 x vs. fair" and the generated page "15.73 |  | "
- row: Key figures at the current price / Free cash flow yield, cells: the sample shows "3.24 % |  | " and the generated page "3.15 % |  | "
- row: Key figures at the current price / Dividend yield, cells: the sample shows "1.22 % |  | " and the generated page "1.29 % |  | "
- row: Key figures at the current price / Market capitalisation, cells: the sample shows "166.5 billion CHF |  | " and the generated page "131.8 CHF |  | "
- row: Key figures at the current price / Net debt per share, cells: the sample shows "1.46 CHF |  | " and the generated page "1.5 CHF |  | "
- row: Fair P/E / 16 x, cells: the sample shows "65 (-27 %) | 68 (-25 %) | 71 (-22 %)" and the generated page "53 (-0.08) | 56 (-0.08) | 59 (-0.08)"
- row: Fair P/E / 19 x, cells: the sample shows "69 (-23 %) | 72 (-20 %) | 75 (-17 %)" and the generated page "57 (-0.08) | 60 (-0.08) | 63 (-0.08)"
- row: Fair P/E / 22 x, cells: the sample shows "72 (-19 %) | 76 (-16 %) | 80 (-12 %)" and the generated page "60 (-0.08) | 64 (-0.08) | 68 (-0.08)"
- row: Fair P/E / 25 x, cells: the sample shows "76 (-16 %) | 80 (-11 %) | 84 (-7 %)" and the generated page "64 (-0.08) | 68 (-0.08) | 72 (-0.08)"
- row: Fair P/E / 28 x, cells: the sample shows "80 (-12 %) | 84 (-7 %) | 89 (-1 %)" and the generated page "68 (-0.08) | 72 (-0.08) | 77 (-0.08)"

## Only in the generated page (5)

- field: ABB EPS 2027 estimate
- field: ABB guidance free cash flow
- field: ABB share analyst consensus target price
- button: Save
- list item: bank reporting bank leu client xy

## Different order (0)
