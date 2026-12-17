namespace _4_tuple
{
    internal class Program
    {
        //obliczanie pola i obwodu
        static (double area, double perimeter) CalculateRectangle(double width, double height)
        {
            double area = width * height;
            double perimeter = 2 * (width + height);

            return (area, perimeter);
        }

        static (double fahrenheit, double kelvin) ConvertTemperature(double celsius)
        {
            double fahreint = celsius * 1.8 + 32;
            double kelvin = celsius + 273.1;

            return (fahreint, kelvin)

        }

        static void Main(string[] args)
        {
            Console.WriteLine("PROSTOKĄT");

            var rectangle = CalculateRectangle(4, 10);

            Console.WriteLine("Pole: " + rectangle.area);
            Console.WriteLine("Obwód: " + rectangle.perimeter);

            

        }
    }
}
