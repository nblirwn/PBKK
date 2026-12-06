namespace Kalkulator
{
    partial class Form1
    {
        private System.ComponentModel.IContainer components = null;

        private Label lblHistory;
        private Label txtDisplay;
        private TableLayoutPanel buttonGrid;

        private Button btnPercent;
        private Button btnClearEntry;
        private Button btnClear;
        private Button btnBackspace;

        private Button btn7;
        private Button btn8;
        private Button btn9;
        private Button btnDivide;

        private Button btn4;
        private Button btn5;
        private Button btn6;
        private Button btnMultiply;

        private Button btn1;
        private Button btn2;
        private Button btn3;
        private Button btnMinus;

        private Button btnNegate;
        private Button btn0;
        private Button btnDecimal;
        private Button btnPlus;

        private Button btnSquare;
        private Button btnSquareRoot;
        private Button btnEquals;

        private Button[] digitButtons = new Button[10];

        protected override void Dispose(bool disposing)
        {
            if (disposing && (components != null))
            {
                components.Dispose();
            }
            base.Dispose(disposing);
        }

        #region Windows Form Designer generated code

        private void InitializeComponent()
        {
            this.SuspendLayout();

            Color bgColor = Color.FromArgb(32, 36, 44);
            Color screenColor = Color.FromArgb(22, 25, 31);
            Color digitColor = Color.FromArgb(70, 76, 88);
            Color functionColor = Color.FromArgb(52, 57, 66);
            Color operatorColor = Color.FromArgb(255, 159, 10);
            Color textColor = Color.White;

            void Style(Button b, Color back)
            {
                b.FlatStyle = FlatStyle.Flat;
                b.FlatAppearance.BorderSize = 0;
                b.FlatAppearance.MouseOverBackColor = ControlPaint.Light(back, 0.15f);
                b.FlatAppearance.MouseDownBackColor = ControlPaint.Dark(back, 0.2f);
                b.BackColor = back;
                b.ForeColor = textColor;
                b.Font = new Font("Segoe UI", 13F, FontStyle.Regular);
                b.Margin = new Padding(4);
                b.Dock = DockStyle.Fill;
            }

            this.AutoScaleMode = AutoScaleMode.Font;
            this.ClientSize = new Size(340, 520);
            this.Font = new Font("Segoe UI", 9F);
            this.BackColor = bgColor;
            this.FormBorderStyle = FormBorderStyle.FixedSingle;
            this.MaximizeBox = false;
            this.StartPosition = FormStartPosition.CenterScreen;
            this.Text = "Kalkulator - Nabil Irawan (5025241231)";
            this.KeyPreview = true;
            this.KeyPress += new KeyPressEventHandler(this.Form1_KeyPress);

            this.lblHistory = new Label();
            this.lblHistory.Dock = DockStyle.Fill;
            this.lblHistory.BackColor = screenColor;
            this.lblHistory.ForeColor = Color.FromArgb(170, 175, 185);
            this.lblHistory.Font = new Font("Segoe UI", 10F);
            this.lblHistory.TextAlign = ContentAlignment.MiddleRight;
            this.lblHistory.Text = "";

            this.txtDisplay = new Label();
            this.txtDisplay.Dock = DockStyle.Fill;
            this.txtDisplay.BackColor = screenColor;
            this.txtDisplay.ForeColor = textColor;
            this.txtDisplay.Font = new Font("Segoe UI", 26F, FontStyle.Bold);
            this.txtDisplay.TextAlign = ContentAlignment.MiddleRight;
            this.txtDisplay.AutoEllipsis = true;
            this.txtDisplay.Text = "0";
            this.txtDisplay.Padding = new Padding(0, 0, 8, 0);

            TableLayoutPanel screen = new TableLayoutPanel();
            screen.Dock = DockStyle.Fill;
            screen.Margin = new Padding(0);
            screen.RowCount = 2;
            screen.RowStyles.Add(new RowStyle(SizeType.Absolute, 26F));
            screen.RowStyles.Add(new RowStyle(SizeType.Absolute, 60F));
            screen.Controls.Add(this.lblHistory, 0, 0);
            screen.Controls.Add(this.txtDisplay, 0, 1);

            this.buttonGrid = new TableLayoutPanel();
            this.buttonGrid.Dock = DockStyle.Fill;
            this.buttonGrid.Margin = new Padding(0);
            this.buttonGrid.ColumnCount = 4;
            this.buttonGrid.RowCount = 6;
            for (int i = 0; i < 4; i++)
                this.buttonGrid.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 25F));
            for (int i = 0; i < 6; i++)
                this.buttonGrid.RowStyles.Add(new RowStyle(SizeType.Percent, 100F / 6));

            this.btnPercent = Make("%", 0, 0, functionColor, this.Percent_Click);
            this.btnClearEntry = Make("CE", 1, 0, functionColor, this.ClearEntry_Click);
            this.btnClear = Make("C", 2, 0, functionColor, this.Clear_Click);
            this.btnBackspace = Make("\u232B", 3, 0, functionColor, this.Backspace_Click);

            this.btn7 = Make("7", 0, 1, digitColor, this.Number_Click);
            this.btn8 = Make("8", 1, 1, digitColor, this.Number_Click);
            this.btn9 = Make("9", 2, 1, digitColor, this.Number_Click);
            this.btnDivide = Make("/", 3, 1, operatorColor, this.Operator_Click);

            this.btn4 = Make("4", 0, 2, digitColor, this.Number_Click);
            this.btn5 = Make("5", 1, 2, digitColor, this.Number_Click);
            this.btn6 = Make("6", 2, 2, digitColor, this.Number_Click);
            this.btnMultiply = Make("x", 3, 2, operatorColor, this.Operator_Click);

            this.btn1 = Make("1", 0, 3, digitColor, this.Number_Click);
            this.btn2 = Make("2", 1, 3, digitColor, this.Number_Click);
            this.btn3 = Make("3", 2, 3, digitColor, this.Number_Click);
            this.btnMinus = Make("-", 3, 3, operatorColor, this.Operator_Click);

            this.btnNegate = Make("+/-", 0, 4, digitColor, this.Negate_Click);
            this.btn0 = Make("0", 1, 4, digitColor, this.Number_Click);
            this.btnDecimal = Make(".", 2, 4, digitColor, this.Decimal_Click);
            this.btnPlus = Make("+", 3, 4, operatorColor, this.Operator_Click);

            this.btnSquare = Make("x\u00B2", 0, 5, functionColor, this.Square_Click);
            this.btnSquareRoot = Make("\u221A", 1, 5, functionColor, this.SquareRoot_Click);
            this.btnEquals = Make("=", 2, 5, operatorColor, this.Equals_Click);
            this.buttonGrid.SetColumnSpan(this.btnEquals, 2);
            this.btnEquals.Font = new Font("Segoe UI", 16F, FontStyle.Bold);

            this.digitButtons = new Button[]
            {
                this.btn0, this.btn1, this.btn2, this.btn3, this.btn4,
                this.btn5, this.btn6, this.btn7, this.btn8, this.btn9
            };

            TableLayoutPanel main = new TableLayoutPanel();
            main.Dock = DockStyle.Fill;
            main.Padding = new Padding(12);
            main.RowCount = 2;
            main.RowStyles.Add(new RowStyle(SizeType.Absolute, 90F));
            main.RowStyles.Add(new RowStyle(SizeType.Percent, 100F));
            main.Controls.Add(screen, 0, 0);
            main.Controls.Add(this.buttonGrid, 0, 1);

            this.Controls.Add(main);
            this.ResumeLayout(false);
            this.PerformLayout();

            Button Make(string text, int col, int row, Color back, EventHandler onClick)
            {
                Button b = new Button();
                b.Text = text;
                Style(b, back);
                b.Click += onClick;
                this.buttonGrid.Controls.Add(b, col, row);
                return b;
            }
        }

        #endregion
    }
}
