# Task 5.6 - 04: Damped ETS Trend Challenger Model

## 1. Specification
- **Formulation**: Additive damped-trend exponential smoothing state-space model.
- **Parameters**:
  - $\alpha$: Level smoothing ($0 < \alpha < 1$).
  - $\beta$: Trend smoothing ($0 < \beta < \alpha$).
  - $\phi$: Damping parameter ($0 < \phi \le 1$).
- **Optimization**: Nelder-Mead algorithm via `scipy.optimize.minimize` (strictly no `statsmodels` dependency).
- **Constraints**: Clamped non-negative forecast values. Horizon restricted to $h \le 5$; $h > 5$ yields `HORIZON_OUTSIDE_VALIDATED_RANGE`.
