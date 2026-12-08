namespace _12_1_wlasciwosci_walidacja
{
    internal class Program
    {
        class Student
        {
            private string firstName;
            private string lastName;
            private int age;
            private string email;
            private string phoneNumber;
            private double scholarship; // stypendium
            private int attendance; // frekwencja
            private double height;
            private string city;
            private int birthYear;
            private double weight;
            private double grade; // ocena
            private int numberOfGrades; // liczba ocen


            // Właściwość przechowująca imię ucznia
            public string FirstName
            {
                get { return firstName; }
                set
                {
                    // sprawdzamy, czy imię nie jest puste
                    if (string.IsNullOrWhiteSpace(value))
                    {
                        throw new ArgumentException("Imię nie może być puste!");
                    }

                    firstName = value;
                }
            }

            public string LastName
            {
                get { return lastName; }
                set
                {
                    // sprawdzamy, czy nazwisko nie jest puste
                    if (string.IsNullOrWhiteSpace(value))
                    {
                        throw new ArgumentException("Nazwisko nie może być puste!");
                    }

                    lastName = value;
                }
            }

            // Właściwość przechowująca wiek ucznia
            public int Age
            {
                get { return age; }
                set
                {
                    // wiek musi mieścić się w zakresie 1-120
                    if (value < 1 || value > 120)
                    {
                        throw new ArgumentException("Niepoprawny wiek!");
                    }

                    age = value;
                }
            }

            // Właściwość przechowująca ocenę ucznia
            public double Grade
            {
                get { return  grade; }
                set
                {
                    // ocena musi mieścić się w zakresie 1-6
                    if (value < 1 || value > 6)
                    {
                        throw new ArgumentException("Ocena musi być od 1 do 6");
                    }

                    grade = value;
                }
            }

            // Email musi zawierać znak @ i kropkę
            public string Email
            {
                get { return email; }
                set
                {
                    if (string.IsNullOrWhiteSpace(value) || !value.Contains("@") || !value.Contains("."))
                        throw new ArgumentException("Niepoprawny email!");

                    email = value;
                }
            }

            // Numer telefonu musi zawierać 9 cyfr
            public string PhoneNumber
            {
                get { return phoneNumber; }
                set
                {
                    if (value == null || value.Length != 9)
                        throw new ArgumentException("Numer musi mieć 9 cyfr!");

                    foreach (char character in value)
                    {
                        if (!char.IsDigit(character))
                            throw new ArgumentException("Numer może zawierać tylko cyfry!");
                    }

                    phoneNumber = value;
                }
            }

            // Stypendium musi wynosić od 0 do 5000
            public double Scholarship
            {
                get { return scholarship; }
                set
                {
                    if (value < 0 || value > 5000)
                        throw new ArgumentException("Stypendium musi być od 0 do 5000!");

                    scholarship = value;
                }
            }



        }
        static void Main(string[] args)
        {
            Student s1 = new Student();

            try
            {
                s1.FirstName = "Jan";
                s1.Age = 120;
                s1.Grade = 5;

                Console.WriteLine("Imię: " + s1.FirstName);
                Console.WriteLine("Wiek: " + s1.Age);
                Console.WriteLine("Ocena: " + s1.Grade);
            }
            catch (ArgumentException ex)
            {
                Console.WriteLine("Błąd: " + ex.Message);
            }
        }
    }
}
