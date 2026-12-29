// Compile with the .NET Framework C# compiler and reference System.Drawing.
using System;
using System.Drawing;
using System.Drawing.Drawing2D;
using System.Drawing.Imaging;
using System.IO;
using System.Linq;

class PrepareHomeImages
{
    static void Resize(string source, string destination, int width, bool jpeg)
    {
        using (var original = Image.FromFile(source))
        using (var bitmap = new Bitmap(width, (int)Math.Round(original.Height * width / (double)original.Width), PixelFormat.Format32bppArgb))
        using (var graphics = Graphics.FromImage(bitmap))
        {
            graphics.CompositingQuality = CompositingQuality.HighQuality;
            graphics.InterpolationMode = InterpolationMode.HighQualityBicubic;
            graphics.PixelOffsetMode = PixelOffsetMode.HighQuality;
            graphics.DrawImage(original, 0, 0, bitmap.Width, bitmap.Height);
            if (jpeg)
            {
                var codec = ImageCodecInfo.GetImageEncoders().First(c => c.MimeType == "image/jpeg");
                using (var parameters = new EncoderParameters(1))
                {
                    parameters.Param[0] = new EncoderParameter(Encoder.Quality, 84L);
                    bitmap.Save(destination, codec, parameters);
                }
            }
            else bitmap.Save(destination, ImageFormat.Png);
        }
    }

    static void Main(string[] args)
    {
        if (args.Length > 2 && (args[0] == "--cards" || args[0] == "--details" || args[0] == "--pages" || args[0] == "--footer" || args[0] == "--logos" || args[0] == "--portraits"))
        {
            var cards = args[0] == "--cards";
            var pages = args[0] == "--pages";
            var footer = args[0] == "--footer";
            var logos = args[0] == "--logos";
            var portraits = args[0] == "--portraits";
            var target = Path.Combine(args[1], logos ? "public/assets/images/logo" : pages || portraits ? "public/assets/images/page-photos" : cards || footer ? "public/assets/images/tour-cards" : "public/assets/images/tour-details");
            Directory.CreateDirectory(target);
            foreach (var source in args.Skip(2))
            {
                using (var image = Image.FromFile(source))
                {
                    foreach (var width in logos || footer || portraits ? new[] { 160, 320 } : pages ? new[] { 480, 800, 1200 } : cards ? new[] { 480, 640, 800 } : new[] { 960, 1440 })
                    {
                        if (image.Width < width) continue;
                        var name = Path.GetFileNameWithoutExtension(source) + "-" + width + (logos ? ".png" : ".jpg");
                        Resize(source, Path.Combine(target, name), width, !logos);
                    }
                }
            }
            return;
        }
        var images = Path.Combine(args.Length > 0 ? args[0] : ".", "public/assets/images");
        foreach (var width in new[] { 640, 960, 1280 })
            Resize(Path.Combine(images, "Home_image.jpeg"), Path.Combine(images, "home-hero-" + width + ".jpg"), width, true);
        foreach (var name in new[] { "logo3", "logo3-white" })
            Resize(Path.Combine(images, "logo", name + ".png"), Path.Combine(images, "logo", name + "-240.png"), 240, false);
    }
}
