using _13_przekazywanie_obiektow_do_metod_i_zwracanie_obiektow_z_metod.Models;

namespace _13_przekazywanie_obiektow_do_metod_i_zwracanie_obiektow_z_metod
{
    internal class Program
    {
        static void Main(string[] args)
        {
            // Tworzenie astronauty
            Astronaut astronaut = new Astronaut();

            astronaut.Name = "Franek";
            astronaut.Age = 28;
            astronaut.Experience = 5;
            astronaut.Energy = 100;
            
            ShowAstronaut(astronaut);

            // Przekazywanie obiektu do metody
            Console.WriteLine("\n--- TRENING ---");

            TrainAstronaut(astronaut);

            ShowAstronaut(astronaut);

            // Odbieranie obiektu zwróconego przez metodę
            Console.WriteLine("\n--- NOWY ASTRONAUTA ---");

            Astronaut newAstronaut = CreateExperiencedAstronaut();

            ShowAstronaut(newAstronaut);

            // Regeneracja energii
            Console.WriteLine("\n--- ODPOCZYNEK ---");

            astronaut.Energy = 40;

            Astronaut restedAstronaut = RestAstronaut(astronaut);

            ShowAstronaut(restedAstronaut);

            // Tworzenie statku kosmicznego
            Spaceship spaceship = new Spaceship();

            spaceship.Name = "Orion";
            spaceship.Fuel = 500;
            spaceship.Capacity = 4;

            // tankowanie statku
            Console.WriteLine("\n--- TANKOWANIE ---");

            RefuelSpaceship(spaceship, 300);

            Console.WriteLine($"Statek: {spaceship.Name}" );
            Console.WriteLine($"Paliwo: {spaceship.Fuel}" );

            // Tworzenie misji
            Mission mission = CreateMission(astronaut, spaceship);

            ShowMission(mission);
        }

        private static void ShowMission(Mission mission)
        {
            throw new NotImplementedException();
        }

        /// <summary>
        /// Tworzy nową misję kosmiczną na podstawie astronauty i statku
        /// </summary>
        /// <param name="astronaut">Astronauta przydzielony do misji</param>
        /// <param name="spaceship">Statek kosmiczny przydzielony do misji</param>
        /// <returns>Nowy obiekt klasy Mission</returns>
        private static Mission CreateMission(Astronaut astronaut, Spaceship spaceship)
        {
            // dokończyć
        }

        /// <summary>
        /// Zwiększa ilość paliwa w statku kosmicznym
        /// Maksymalna ilość paliwa wynosi 1000 jednostek
        /// </summary>
        /// <param name="s">Obiekt statku kosmicznego</param>
        /// <param name="fuel">Ilość paliwa, którą należy dodać</param>
        private static void RefuelSpaceship(Spaceship s, int fuel)
        {
            s.Fuel += fuel;

            if (s.Fuel > 1000)
            {
                s.Fuel = 1000;
            }
        }

        /// <summary>
        /// Przywraca astronaucie pełny poziom energii
        /// Zwraca referencję do zmodyfikowanego obiektu
        /// </summary>
        /// <param name="astronaut">Obiekt astronauty, który odpoczywa</param>
        /// <returns>Obiekt astronauty po regeneracji energii</returns>
        private static Astronaut RestAstronaut(Astronaut astronaut)
        {
            astronaut.Energy = 100;
            return astronaut;
        }

        /// <summary>
        /// Tworzy nowego astronautę i zwraca utworzony obiekt
        /// </summary>
        /// <returns>Nowy obiekt klasy Astronaut</returns>
        private static Astronaut CreateExperiencedAstronaut()
        {
            Astronaut a = new Astronaut();

            a.Name = "Janusz";
            a.Age = 32;
            a.Experience = 10;
            a.Energy = 100;

            return a;
        }

        /// <summary>
        /// Zwiększa doświadczenie astronauty i zmniejsza jego energię
        /// Modyfikuje przekazany obiekt
        /// </summary>
        /// <param name="astronaut">Obiekt astronauty, który ma zostać wytrenowany</param>
        private static void TrainAstronaut(Astronaut astronaut)
        {
            astronaut.Experience += 2;
            astronaut.Energy -= 10;
        }

        /// <summary>
        /// Wyświetla informacje o astronaucie
        /// </summary>
        /// <param name="astronaut">Obiekt astronauty przekazany do metody</param>
        private static void ShowAstronaut(Astronaut astronaut)
        {
            Console.WriteLine("\n--- ASTRONAUTA ---");
            Console.WriteLine($"Imię: {astronaut.Name}");
            Console.WriteLine($"Wiek: {astronaut.Age}");
            Console.WriteLine($"Doświadczenie: {astronaut.Experience}");
            Console.WriteLine($"Energia: {astronaut.Energy}");
        }
    }
}
