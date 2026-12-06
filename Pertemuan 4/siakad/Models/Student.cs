using System;
using System.Linq;

namespace StudentDashboardApp.Models
{
    public class Student
    {
        public string Nim { get; set; } = "";
        public string Nama { get; set; } = "";
        public string Prodi { get; set; } = "";
        public string JenisKelamin { get; set; } = "";
        public DateTime TanggalLahir { get; set; }
        public string Alamat { get; set; } = "";
        public string NoTelepon { get; set; } = "";
        public DateTime DitambahkanPada { get; set; } = DateTime.Now;

        public int Umur
        {
            get
            {
                int umur = DateTime.Today.Year - TanggalLahir.Year;
                if (TanggalLahir.Date > DateTime.Today.AddYears(-umur))
                {
                    umur--;
                }
                return umur;
            }
        }

        public string Inisial
        {
            get
            {
                string[] kata = Nama.Split(new[] { ' ' }, StringSplitOptions.RemoveEmptyEntries);
                return string.Concat(kata.Take(2).Select(k => char.ToUpper(k[0])));
            }
        }

        public override string ToString()
        {
            return $"{Nim} | {Nama} | {Prodi}";
        }
    }
}
