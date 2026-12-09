using System;
using System.Linq;

namespace StudentManager.Models
{
    public class Student
    {
        public int Id { get; set; }
        public string NIM { get; set; } = "";
        public string Nama { get; set; } = "";
        public string Jurusan { get; set; } = "";
        public string Gender { get; set; } = "";
        public string Email { get; set; } = "";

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
            return $"{NIM} | {Nama} | {Jurusan}";
        }
    }
}
