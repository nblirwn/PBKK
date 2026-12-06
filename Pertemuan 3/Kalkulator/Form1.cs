using System.Globalization;

namespace Kalkulator
{
    public partial class Form1 : Form
    {
        private double? accumulator;
        private string? pendingOperator;
        private bool freshInput = true;

        public Form1()
        {
            InitializeComponent();
        }

        private double CurrentValue()
        {
            return double.Parse(txtDisplay.Text, CultureInfo.InvariantCulture);
        }

        private static string Format(double value)
        {
            if (double.IsInfinity(value) || double.IsNaN(value))
                return "Tidak terdefinisi";

            return value.ToString("0.############", CultureInfo.InvariantCulture);
        }

        private static double Compute(double left, string op, double right)
        {
            return op switch
            {
                "+" => left + right,
                "-" => left - right,
                "x" => left * right,
                "/" => right == 0 ? double.NaN : left / right,
                _ => right
            };
        }

        private void EvaluatePending()
        {
            if (pendingOperator == null || accumulator == null)
            {
                accumulator = CurrentValue();
                return;
            }

            accumulator = Compute(accumulator.Value, pendingOperator, CurrentValue());
            txtDisplay.Text = Format(accumulator.Value);
        }

        private void Reset(string displayText = "0")
        {
            accumulator = null;
            pendingOperator = null;
            freshInput = true;
            txtDisplay.Text = displayText;
            lblHistory.Text = "";
        }

        private void Number_Click(object sender, EventArgs e)
        {
            string digit = ((Button)sender).Text;

            if (freshInput || txtDisplay.Text == "0")
            {
                txtDisplay.Text = digit;
                freshInput = false;
            }
            else
            {
                txtDisplay.Text += digit;
            }
        }

        private void Decimal_Click(object sender, EventArgs e)
        {
            if (freshInput)
            {
                txtDisplay.Text = "0.";
                freshInput = false;
            }
            else if (!txtDisplay.Text.Contains('.'))
            {
                txtDisplay.Text += ".";
            }
        }

        private void Operator_Click(object sender, EventArgs e)
        {
            string op = ((Button)sender).Text;

            if (pendingOperator != null && freshInput)
            {
                pendingOperator = op;
            }
            else
            {
                EvaluatePending();
                pendingOperator = op;
            }

            lblHistory.Text = $"{Format(accumulator!.Value)} {op}";
            freshInput = true;
        }

        private void Equals_Click(object sender, EventArgs e)
        {
            if (pendingOperator == null || accumulator == null)
                return;

            double right = CurrentValue();
            double result = Compute(accumulator.Value, pendingOperator, right);

            lblHistory.Text = $"{Format(accumulator.Value)} {pendingOperator} {Format(right)} =";
            txtDisplay.Text = Format(result);

            accumulator = null;
            pendingOperator = null;
            freshInput = true;
        }

        private void ClearEntry_Click(object sender, EventArgs e)
        {
            txtDisplay.Text = "0";
            freshInput = true;
        }

        private void Clear_Click(object sender, EventArgs e)
        {
            Reset();
        }

        private void Backspace_Click(object sender, EventArgs e)
        {
            if (freshInput)
                return;

            string text = txtDisplay.Text;
            text = text.Length > 1 ? text[..^1] : "0";
            txtDisplay.Text = text == "-" ? "0" : text;
        }

        private void Negate_Click(object sender, EventArgs e)
        {
            if (txtDisplay.Text == "0")
                return;

            if (txtDisplay.Text.StartsWith('-'))
                txtDisplay.Text = txtDisplay.Text[1..];
            else
                txtDisplay.Text = "-" + txtDisplay.Text;
        }

        private void Percent_Click(object sender, EventArgs e)
        {
            double current = CurrentValue();

            double baseValue = pendingOperator is "+" or "-" && accumulator != null
                ? accumulator.Value
                : current;

            txtDisplay.Text = Format(current * baseValue / 100);
        }

        private void Square_Click(object sender, EventArgs e)
        {
            double current = CurrentValue();
            lblHistory.Text = $"sqr({Format(current)})";
            txtDisplay.Text = Format(current * current);
            freshInput = true;
        }

        private void SquareRoot_Click(object sender, EventArgs e)
        {
            double current = CurrentValue();
            lblHistory.Text = $"\u221A({Format(current)})";
            txtDisplay.Text = current < 0 ? "Tidak terdefinisi" : Format(Math.Sqrt(current));
            freshInput = true;
        }

        private void Form1_KeyPress(object sender, KeyPressEventArgs e)
        {
            Button? target = e.KeyChar switch
            {
                >= '0' and <= '9' => digitButtons[e.KeyChar - '0'],
                '.' or ',' => btnDecimal,
                '+' => btnPlus,
                '-' => btnMinus,
                '*' => btnMultiply,
                '/' => btnDivide,
                '=' or (char)Keys.Enter => btnEquals,
                (char)Keys.Back => btnBackspace,
                (char)Keys.Escape => btnClear,
                '%' => btnPercent,
                _ => null
            };

            if (target == null)
                return;

            target.PerformClick();
            e.Handled = true;
        }
    }
}
