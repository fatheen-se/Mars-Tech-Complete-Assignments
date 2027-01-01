"use client";

import { useRef } from "react";
import { portfolioConfig } from "@/config/portfolio";
import { Briefcase, Calendar, CheckCircle2 } from "lucide-react";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";
import { useGSAP } from "@gsap/react";

if (typeof window !== "undefined") {
  gsap.registerPlugin(ScrollTrigger, useGSAP);
}

export const Experience = () => {
  const containerRef = useRef<HTMLDivElement>(null);
  const itemsRef = useRef<(HTMLDivElement | null)[]>([]);

  useGSAP(() => {
    if (!containerRef.current) return;

    // Reveal animations for each item
    itemsRef.current.forEach((item) => {
      if (!item) return;
      
      gsap.fromTo(item, 
        { 
          opacity: 0, 
          y: 40
        },
        {
          opacity: 1,
          y: 0,
          duration: 0.8,
          ease: "power3.out",
          scrollTrigger: {
            trigger: item,
            start: "top 85%",
            toggleActions: "play none none reverse"
          }
        }
      );
    });
  }, { scope: containerRef });

  return (
    <section id="experience" className="py-24 relative bg-background">
      <div className="container mx-auto px-6 relative" ref={containerRef}>
        <div className="text-center mb-16">
          <h2 className="text-3xl md:text-5xl font-bold font-display mb-4">Experience</h2>
          <div className="w-20 h-1 bg-linear-to-r from-primary to-secondary rounded-full mx-auto" />
        </div>

        <div className="max-w-4xl mx-auto space-y-8">
          {portfolioConfig.experience.map((exp, index) => {
            return (
              <div 
                key={index}
                ref={(el) => { itemsRef.current[index] = el; }}
                className="w-full"
              >
                {/* Content Card */}
                <div className="glassmorphism p-6 md:p-8 rounded-2xl relative overflow-hidden group hover:border-primary/50 transition-colors duration-300">
                  {/* Subtle hover glow */}
                  <div className="absolute inset-0 bg-linear-to-br from-primary/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none" />
                  
                  <div className="flex flex-col md:flex-row md:items-start justify-between gap-4 mb-4">
                    <div>
                      <h3 className="text-2xl font-bold text-foreground">{exp.role}</h3>
                      <div className="flex items-center space-x-2 text-primary mt-1.5">
                        <Briefcase className="w-4 h-4" />
                        <span className="font-semibold text-lg">{exp.company}</span>
                      </div>
                    </div>
                    
                    <div className="flex items-center text-sm font-medium text-muted-foreground bg-secondary/10 border border-secondary/20 px-3 py-1.5 rounded-full w-fit">
                      <Calendar className="w-4 h-4 mr-2" />
                      {exp.duration}
                    </div>
                  </div>
                  
                  <ul className="space-y-3 mb-4 mt-6">
                    {exp.achievements.map((ach, i) => (
                      <li key={i} className="flex items-start">
                        <CheckCircle2 className="w-5 h-5 mr-3 text-success shrink-0 mt-0.5" />
                        <span className="text-base text-muted-foreground leading-relaxed">{ach}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              </div>
            );
          })}
        </div>
      </div>
    </section>
  );
};
