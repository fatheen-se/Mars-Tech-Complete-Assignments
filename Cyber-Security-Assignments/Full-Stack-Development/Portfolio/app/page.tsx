"use client";

import { useEffect, useState } from "react";
import { LoadingScreen } from "@/components/ui/loading-screen";
import { Navbar } from "@/components/layout/navbar";
import { Hero } from "@/components/sections/hero";
import { AboutBento } from "@/components/sections/about-bento";
import { Experience } from "@/components/sections/experience";
import { Projects } from "@/components/sections/projects";
import { Services } from "@/components/sections/services";
import { Contact } from "@/components/sections/contact";
import { Certificates } from "@/components/sections/certificates";
import { Footer } from "@/components/layout/footer";

import { Skills } from "@/components/sections/skills";

export default function Home() {
  const [isLoaded, setIsLoaded] = useState(false);

  useEffect(() => {
    // A simple timer to match the loading screen
    // The loading screen component handles its own unmount, 
    // but we can use this state to trigger intro animations if needed.
    const timer = setTimeout(() => {
      setIsLoaded(true);
    }, 2400); // 2000ms duration + 400ms delay in loading-screen
    return () => clearTimeout(timer);
  }, []);

  return (
    <main className="relative min-h-screen selection:bg-primary/30">
      <LoadingScreen />
      
      {/* We will uncomment these as we build them */}
      <Navbar />
      
      <div className="flex flex-col">
        <Hero />
        <AboutBento />
        <Skills />
        <Experience />
        <Certificates />
        <Projects />
        <Services />
        <Contact />
      </div>

      <Footer />
    </main>
  );
}
