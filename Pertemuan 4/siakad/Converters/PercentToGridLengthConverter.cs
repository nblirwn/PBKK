using System;
using System.Globalization;
using System.Windows;
using System.Windows.Data;

namespace StudentDashboardApp.Converters
{
    public class PercentToGridLengthConverter : IValueConverter
    {
        public object Convert(object value, Type targetType, object parameter, CultureInfo culture)
        {
            double angka = value == null ? 0 : System.Convert.ToDouble(value, CultureInfo.InvariantCulture);
            return new GridLength(angka, GridUnitType.Star);
        }

        public object ConvertBack(object value, Type targetType, object parameter, CultureInfo culture)
        {
            return Binding.DoNothing;
        }
    }
}
