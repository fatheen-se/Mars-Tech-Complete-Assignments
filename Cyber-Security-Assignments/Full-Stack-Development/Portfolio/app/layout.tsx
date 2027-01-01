import type { Metadata } from "next";
import { Inter, Space_Grotesk } from "next/font/google";
import localFont from "next/font/local";
import "./globals.css";
import { ThemeProvider } from "@/components/theme-provider";
import { SmoothScroll } from "@/components/ui/smooth-scroll";
import { CustomCursor } from "@/components/ui/custom-cursor";
import { CommandPalette } from "@/components/ui/command-palette";
import { portfolioConfig } from "@/config/portfolio";

const inter = Inter({
  subsets: ["latin"],
  variable: "--font-sans",
});

const spaceGrotesk = Space_Grotesk({
  subsets: ["latin"],
  variable: "--font-mono",
});

// Since Cal Sans might not be available, I will use a placeholder or system font for display if not found, 
// but using a fallback like standard sans is fine. We can just use inter for display as well for now.
// For production, Cal Sans local font should be added, but skipping for this skeleton.

export const metadata: Metadata = {
  metadataBase: new URL(`https://${portfolioConfig.socials.portfolio}`),
  title: `${portfolioConfig.name} - ${portfolioConfig.title}`,
  description: portfolioConfig.bio,
  openGraph: {
    title: `${portfolioConfig.name} - ${portfolioConfig.title}`,
    description: portfolioConfig.tagline,
    url: `https://${portfolioConfig.socials.portfolio}`,
    siteName: portfolioConfig.name,
    images: [
      {
        url: "/og-image.jpg", // Placeholder
        width: 1200,
        height: 630,
        alt: `${portfolioConfig.name} - Portfolio`,
      },
    ],
    locale: "en_US",
    type: "website",
  },
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  const jsonLd = {
    "@context": "https://schema.org",
    "@type": "Person",
    name: portfolioConfig.name,
    jobTitle: portfolioConfig.title,
    url: `https://${portfolioConfig.socials.portfolio}`,
    sameAs: [
      portfolioConfig.socials.github,
      portfolioConfig.socials.linkedin,
    ],
  };

  return (
    <html lang="en" suppressHydrationWarning>
      <head>
        <script
          type="application/ld+json"
          dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }}
        />
      </head>
      <body
        className={`${inter.variable} ${spaceGrotesk.variable} font-sans antialiased bg-background text-foreground selection:bg-primary/30`}
        suppressHydrationWarning
      >
        <ThemeProvider
          attribute="class"
          defaultTheme="dark"
          enableSystem
          disableTransitionOnChange
        >
          <SmoothScroll>
            <CustomCursor />
            <CommandPalette />
            {children}
          </SmoothScroll>
        </ThemeProvider>
      </body>
    </html>
  );
}
