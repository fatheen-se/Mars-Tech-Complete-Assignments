"use client";

import { useState, useEffect } from "react";
import Image from "next/image";
import { motion, AnimatePresence } from "framer-motion";
import { portfolioConfig } from "@/config/portfolio";
import { Award, ExternalLink, ChevronLeft, ChevronRight } from "lucide-react";

export const Certificates = () => {
  const [currentIndex, setCurrentIndex] = useState(0);
  const [isHovered, setIsHovered] = useState(false);
  const certificates = portfolioConfig.certificates;

  useEffect(() => {
    if (!certificates || certificates.length === 0) return;
    if (isHovered) return;

    const interval = setInterval(() => {
      setCurrentIndex((prev) => (prev + 1) % certificates.length);
    }, 4000);

    return () => clearInterval(interval);
  }, [certificates, isHovered]);

  if (!certificates || certificates.length === 0) return null;

  const nextSlide = () => setCurrentIndex((prev) => (prev + 1) % certificates.length);
  const prevSlide = () => setCurrentIndex((prev) => (prev - 1 + certificates.length) % certificates.length);

  return (
    <section id="certificates" className="py-24 relative overflow-hidden">
      <div className="absolute top-1/2 right-0 w-[500px] h-[500px] bg-secondary/5 rounded-full blur-[120px] pointer-events-none -translate-y-1/2" />
      
      <div className="container mx-auto px-6 relative z-10">
        <div className="text-center max-w-2xl mx-auto mb-16">
          <motion.h2 
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            className="text-3xl md:text-5xl font-bold font-display mb-4"
          >
            Certifications
          </motion.h2>
          <motion.div 
            initial={{ opacity: 0, scaleX: 0 }}
            whileInView={{ opacity: 1, scaleX: 1 }}
            viewport={{ once: true }}
            className="w-20 h-1 bg-linear-to-r from-primary to-secondary rounded-full mx-auto mb-6"
          />
          <motion.p 
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            transition={{ delay: 0.1 }}
            className="text-muted-foreground"
          >
            Continuous learning and validation of expertise across cloud architecture, security, and full-stack development.
          </motion.p>
        </div>

        <div 
          className="relative h-[550px] w-full flex items-center justify-center [perspective:1000px]"
          onMouseEnter={() => setIsHovered(true)}
          onMouseLeave={() => setIsHovered(false)}
        >
          <div className="absolute left-0 md:left-10 z-20 hidden md:block">
            <button 
              onClick={prevSlide}
              className="p-3 rounded-full glassmorphism text-foreground hover:text-primary border border-white/10 hover:border-primary/50 transition-all hover:scale-110 shadow-lg"
            >
              <ChevronLeft className="w-6 h-6" />
            </button>
          </div>

          <div className="absolute right-0 md:right-10 z-20 hidden md:block">
            <button 
              onClick={nextSlide}
              className="p-3 rounded-full glassmorphism text-foreground hover:text-primary border border-white/10 hover:border-primary/50 transition-all hover:scale-110 shadow-lg"
            >
              <ChevronRight className="w-6 h-6" />
            </button>
          </div>

          <div className="relative w-full max-w-7xl h-full flex items-center justify-center">
            <AnimatePresence initial={false}>
              {certificates.map((cert, index) => {
                // Calculate offset for infinite loop layout
                let offset = index - currentIndex;
                const halfLength = Math.floor(certificates.length / 2);
                
                // Adjust offset to wrap around correctly
                if (offset > halfLength) offset -= certificates.length;
                if (offset < -halfLength) offset += certificates.length;
                
                const isCenter = offset === 0;
                
                // Only render items close to the center for performance
                if (Math.abs(offset) > 2) return null;

                // Adjust for mobile screens: smaller translation
                const xOffset = typeof window !== 'undefined' && window.innerWidth < 768 ? offset * 260 : offset * 320;

                return (
                  <motion.div
                    key={index}
                    initial={false}
                    animate={{
                      x: xOffset,
                      scale: isCenter ? 1 : 0.85,
                      opacity: isCenter ? 1 : (Math.abs(offset) === 1 ? 0.3 : 0),
                      zIndex: isCenter ? 10 : 5 - Math.abs(offset),
                      rotateY: offset * -5 // Subtle 3D tilt effect
                    }}
                    transition={{ duration: 0.6, ease: [0.16, 1, 0.3, 1] }}
                    className="absolute w-full max-w-[320px] md:max-w-[360px] cursor-pointer"
                    onClick={() => setCurrentIndex(index)}
                  >
                    <div className={`relative glassmorphism rounded-2xl p-6 border transition-colors h-[480px] flex flex-col bg-background/80 overflow-hidden shadow-2xl ${isCenter ? 'border-primary/50' : 'border-white/5 hover:border-white/20'}`}>
                      {cert.image && (
                         <div className="relative w-full aspect-[4/3] mb-6 rounded-lg overflow-hidden border border-white/5 bg-white/5 shrink-0 flex items-center justify-center p-2">
                           <Image src={cert.image} alt={cert.name} fill className="object-contain p-2" />
                         </div>
                      )}
                      
                      <div className="flex items-start justify-between mb-4">
                        <div className="w-10 h-10 md:w-12 md:h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary shrink-0">
                          <Award className="w-5 h-5 md:w-6 md:h-6" />
                        </div>
                        <span className="text-xs font-bold font-mono text-muted-foreground bg-white/5 px-3 py-1 rounded-full">
                          {cert.date}
                        </span>
                      </div>
                      
                      <h3 className="text-lg md:text-xl font-bold font-display text-foreground mb-2 line-clamp-2">
                        {cert.name}
                      </h3>
                      
                      <p className="text-muted-foreground text-xs md:text-sm mb-6 flex-1 line-clamp-2">
                        Issued by {cert.issuer}
                      </p>
                      
                      <div className="flex items-center justify-between mt-auto pt-4 border-t border-white/5">
                        <span className="text-[10px] md:text-xs font-mono text-muted-foreground truncate mr-4">
                          ID: {cert.credentialId}
                        </span>
                        <a href={cert.link} target="_blank" rel="noopener noreferrer" className="text-primary hover:scale-110 transition-transform p-2 bg-primary/10 rounded-full shrink-0">
                          <ExternalLink className="w-4 h-4" />
                        </a>
                      </div>
                    </div>
                  </motion.div>
                );
              })}
            </AnimatePresence>
          </div>
          
          {/* Mobile Indicators */}
          <div className="absolute bottom-0 left-1/2 -translate-x-1/2 flex space-x-2 md:hidden">
             {certificates.map((_, i) => (
               <button 
                 key={i} 
                 onClick={() => setCurrentIndex(i)}
                 className={`w-2 h-2 rounded-full transition-colors ${i === currentIndex ? 'bg-primary' : 'bg-white/20'}`}
               />
             ))}
          </div>
        </div>
      </div>
    </section>
  );
};
