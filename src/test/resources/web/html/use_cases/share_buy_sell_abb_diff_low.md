# Differences of share_buy_sell_abb_js.html#low to share_buy_sell_abb_sample.html#low

Change the generated page share_buy_sell_abb_js.html#low so that it shows what the hand made sample share_buy_sell_abb_sample.html#low shows: add what is missing, correct what differs and remove what only the generated page has, unless the sample lacks it by mistake. A number can differ for a good reason, because the sample calculates its numbers with its own script, so check the value or the formula before changing it. Fix a finding in the use case json or in the calculator renderer, never in the sample or in the generated snapshot.

## Missing in the generated page (1)

- verdict: Sell - under your assumptions the share trades 19 % above its target

## Different (49)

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
- row: Target price by method / Earnings multiple, sub text: the sample shows "2.55 CHF x 17.0" and the generated page ""
- row: Target price by method / Earnings multiple, cells: the sample shows "43.35 CHF | 20 % | -21.2 %" and the generated page "43.4 CHF | 20 % | -6.04 %"
- row: Target price by method / Discounted cash flow, sub text: the sample shows "1.76 CHF free cash flow per share, 4.0 % for 5 years, then 1.50 %, at 6.0 %" and the generated page ""
- row: Target price by method / Discounted cash flow, cells: the sample shows "44.97 CHF | 40 % | -18.2 %" and the generated page "11.9 CHF | 40 % | -11 %"
- row: Target price by method / Enterprise value multiple, sub text: the sample shows "7.0 billion USD x 15.0 minus -1.00 billion net debt" and the generated page "7.0 USD billion USD x 15.0 minus -1.0 USD billion net debt"
- row: Target price by method / Enterprise value multiple, cells: the sample shows "46.76 CHF | 20 % | -15.0 %" and the generated page "46.8 CHF | 20 % | -6.73 %"
- row: Target price by method / Dividend discount, cells: the sample shows "27.47 CHF | 10 % | -50.1 %" and the generated page "32.9 CHF | 10 % | -55 %"
- row: Target price by method / Analyst consensus, cells: the sample shows "57.00 CHF | 10 % | +3.6 %" and the generated page "5.65 % |  | +5.65 %"
- row: Target price by method / Weighted target price, cells: the sample shows "44.46 CHF | 100 % | -19.2 %" and the generated page "31.8 CHF |  | "
- row: Target price by method / Expected annual return, sub text: the sample shows "price to target over 2 years, plus 1.45 % dividend yield" and the generated page "price to target over 2.0 a years, plus 1.59 % % dividend yield"
- row: Target price by method / Expected annual return, cells: the sample shows "-8.6 %/a |  | " and the generated page "-1.54 % |  | "
- row: Target price by method / Buy below / sell above, sub text: the sample shows "the prices at which the verdict flips, with your margin of safety" and the generated page "the prices at which the verdict flips, with your margin of safety; the buy threshold in the target column, the sell threshold in the vs. price column"
- row: Target price by method / Buy below / sell above, cells: the sample shows "42.34 CHF |  | 46.80 CHF" and the generated page "30.3 CHF |  | "
- row: Key figures at the current price / Price-earnings ratio, last twelve months, cells: the sample shows "30.6 x |  | " and the generated page "31.81 |  | "
- row: Key figures at the current price / Price-earnings ratio on 2027 estimate, cells: the sample shows "21.6 x |  | +4.6 x vs. fair" and the generated page "23.42 |  | "
- row: Key figures at the current price / PEG ratio, sub text: the sample shows "forward P/E divided by 13.3 % earnings growth 2026 to 2027" and the generated page "forward P/E divided by 13 % % earnings growth 2026 to 2027"
- row: Key figures at the current price / PEG ratio, cells: the sample shows "1.62 |  | " and the generated page "1.76 |  | "
- row: Key figures at the current price / EV/EBITA 2026, cells: the sample shows "17.7 x |  | +2.7 x vs. fair" and the generated page "24.96 |  | "
- row: Key figures at the current price / Free cash flow yield, cells: the sample shows "3.21 % |  | " and the generated page "3.15 % |  | "
- row: Key figures at the current price / Dividend yield, cells: the sample shows "1.45 % |  | " and the generated page "1.29 % |  | "
- row: Key figures at the current price / Market capitalisation, cells: the sample shows "93.5 billion CHF |  | " and the generated page "131.8 CHF |  | "
- row: Key figures at the current price / Net debt per share, cells: the sample shows "-0.44 CHF |  | " and the generated page "-0.4 CHF |  | "
- row: Fair P/E / 16 x, cells: the sample shows "44 (-21 %) | 45 (-19 %) | 46 (-17 %)" and the generated page "31 (-0.08) | 32 (-0.08) | 33 (-0.08)"
- row: Fair P/E / 19 x, cells: the sample shows "45 (-18 %) | 46 (-16 %) | 48 (-13 %)" and the generated page "33 (-0.08) | 34 (-0.08) | 35 (-0.08)"
- row: Fair P/E / 22 x, cells: the sample shows "47 (-15 %) | 48 (-12 %) | 50 (-10 %)" and the generated page "34 (-0.08) | 35 (-0.08) | 37 (-0.08)"
- row: Fair P/E / 25 x, cells: the sample shows "48 (-12 %) | 50 (-9 %) | 52 (-6 %)" and the generated page "35 (-0.08) | 37 (-0.08) | 39 (-0.08)"
- row: Fair P/E / 28 x, cells: the sample shows "50 (-10 %) | 52 (-6 %) | 53 (-3 %)" and the generated page "37 (-0.08) | 39 (-0.08) | 41 (-0.08)"

## Only in the generated page (6)

- field: ABB EPS 2027 estimate
- field: ABB guidance free cash flow
- field: ABB share analyst consensus target price
- verdict: Sell - under your assumptions the share trades {upside} % above its target
- button: Save
- list item: bank reporting bank leu client xy

## Different order (0)
