"use client";

import { motion } from "framer-motion";
import { portfolioConfig } from "@/config/portfolio";
import { MapPin, Star, GitCommit, Users, ShieldCheck, Zap, Activity } from "lucide-react";
import Image from "next/image";

export const AboutBento = () => {
  return (
    <section id="about" className="py-24 relative">
      <div className="container mx-auto px-6">
        
        <motion.div 
          initial={{ opacity: 0, y: 20 }}
          whileInView={{ opacity: 1, y: 0 }}
          viewport={{ once: true }}
          className="mb-16"
        >
          <h2 className="text-3xl md:text-5xl font-bold font-display mb-4">About Me</h2>
          <div className="w-20 h-1 bg-linear-to-r from-primary to-secondary rounded-full" />
        </motion.div>

        <div className="max-w-4xl mx-auto">
          
          {/* Card A: Bio (Full Width) */}
          <motion.div 
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            className="glassmorphism p-8 md:p-12 rounded-3xl relative overflow-hidden group"
          >
            <div className="absolute top-0 right-0 w-64 h-64 bg-primary/10 rounded-full blur-[80px] -translate-y-1/2 translate-x-1/2" />
            
            <div className="flex flex-col md:flex-row gap-10 items-center md:items-start relative z-10 text-center md:text-left">
              <div className="w-32 h-32 md:w-40 md:h-40 rounded-full bg-linear-to-tr from-primary to-secondary p-1 shrink-0">
                 <div className="w-full h-full rounded-full bg-background overflow-hidden relative shadow-[0_0_20px_rgba(56,189,248,0.3)]">
                    {portfolioConfig.photo.url ? (
                      <Image src={portfolioConfig.photo.url} alt="Profile" fill className="object-cover" />
                    ) : (
                      <div className="w-full h-full flex items-center justify-center text-xl font-bold">{portfolioConfig.photo.initials}</div>
                    )}
                 </div>
              </div>
              
              <div className="flex-1">
                <h3 className="text-3xl font-bold text-foreground mb-2">{portfolioConfig.name}</h3>
                <p className="text-primary font-medium text-lg mb-6">{portfolioConfig.title}</p>
                <p className="text-muted-foreground leading-relaxed mb-8 text-justify">
                  {portfolioConfig.bio}
                </p>
                <div className="flex items-center justify-center md:justify-start text-sm font-semibold text-muted-foreground bg-white/5 border border-white/10 px-4 py-2 rounded-full w-fit mx-auto md:mx-0">
                  <MapPin className="w-4 h-4 mr-2 text-secondary" />
                  {portfolioConfig.location}
                </div>
              </div>
            </div>
          </motion.div>

        </div>
      </div>
    </section>
  );
};
