# Differences of pv_lifetime_balance_no_js.html to pv_lifetime_balance_sample.html

Change the generated page pv_lifetime_balance_no_js.html so that it shows what the hand made sample pv_lifetime_balance_sample.html shows: add what is missing, correct what differs and remove what only the generated page has, unless the sample lacks it by mistake. A number can differ for a good reason, because the sample calculates its numbers with its own script, so check the value or the formula before changing it. Fix a finding in the use case json or in the calculator renderer, never in the sample or in the generated snapshot.

## Missing in the generated page (2)

- field: east-west yield factor
- row: CO₂-eq saved, net of production emissions / vs. Swiss hydropower (8.3 g/kWh)

## Different (6)

- row: Electricity / PV production, cells: the sample shows "248'880 kWh | 8'296 kWh" and the generated page "248.9 MWh | 8'296 kWh"
- row: Electricity / Used directly, cells: the sample shows "47'250 kWh | 1'575 kWh" and the generated page "47.3 MWh | 1'575 kWh"
- row: Electricity / Used via battery, cells: the sample shows "66'713 kWh | 2'224 kWh" and the generated page "66.7 MWh | 2'224 kWh"
- row: Electricity / Exported to grid, cells: the sample shows "127'504 kWh | 4'250 kWh" and the generated page "127.5 MWh | 4'250 kWh"
- row: Electricity / Battery losses, cells: the sample shows "7'413 kWh | 247 kWh" and the generated page "7.4 MWh | 247 kWh"
- row: Electricity / Grid import still needed, cells: the sample shows "21'037 kWh | 701 kWh" and the generated page "21.0 MWh | 701 kWh"

## Only in the generated page (1)

- row: CO₂-eq saved, net of production emissions / vs. Swiss hydropower (8.30 g/kWh)

## Different order (0)
