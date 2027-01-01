"use client";

import { useRef } from "react";
import { portfolioConfig } from "@/config/portfolio";
import { motion } from "framer-motion";

export const Skills = () => {
  return (
    <section id="skills" className="py-24 relative bg-background/50">
      <div className="container mx-auto px-6">
        <div className="flex flex-col items-center justify-center text-center mb-16 gap-4">
          <motion.h2 
            initial={{ opacity: 0, y: 20 }}
            whileInView={{ opacity: 1, y: 0 }}
            viewport={{ once: true }}
            className="text-3xl md:text-5xl font-bold font-display mb-4"
          >
            Technical Skills
          </motion.h2>
          <motion.div 
            initial={{ opacity: 0, scaleX: 0 }}
            whileInView={{ opacity: 1, scaleX: 1 }}
            viewport={{ once: true }}
            className="w-20 h-1 bg-linear-to-r from-primary to-secondary rounded-full mx-auto"
          />
        </div>

        <div className="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
          {Object.entries(portfolioConfig.technicalSkills).map(([category, skills], categoryIndex) => (
            <motion.div 
              key={category}
              initial={{ opacity: 0, y: 20 }}
              whileInView={{ opacity: 1, y: 0 }}
              viewport={{ once: true }}
              transition={{ duration: 0.5, delay: categoryIndex * 0.1 }}
              className="glassmorphism p-8 rounded-3xl border border-white/5 bg-white/[0.02]"
            >
              <h3 className="text-2xl font-bold text-foreground mb-6 font-display border-b border-white/10 pb-4">
                {category}
              </h3>
              <div className="flex flex-wrap gap-3">
                {skills.map((skill, index) => (
                  <motion.div
                    key={skill}
                    initial={{ opacity: 0, scale: 0.8 }}
                    whileInView={{ opacity: 1, scale: 1 }}
                    viewport={{ once: true }}
                    transition={{ 
                      duration: 0.4, 
                      delay: (categoryIndex * 0.1) + (index * 0.03),
                      type: "spring",
                      stiffness: 100 
                    }}
                    className="px-4 py-2 rounded-xl bg-white/5 border border-white/10 hover:border-primary/50 hover:bg-primary/10 transition-colors shadow-sm cursor-default"
                  >
                    <span className="text-sm md:text-base font-medium text-slate-200">
                      {skill}
                    </span>
                  </motion.div>
                ))}
              </div>
            </motion.div>
          ))}
        </div>
      </div>
    </section>
  );
};
