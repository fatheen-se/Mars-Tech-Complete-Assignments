"use client";

import { useEffect, useState } from "react";
import { motion, AnimatePresence } from "framer-motion";

export const LoadingScreen = () => {
  const [progress, setProgress] = useState(0);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    document.body.style.overflow = "hidden";
    
    // Bulletproof fallback: Guarantee the loading screen dismisses after 2.5 seconds
    // even if the mobile OS throttles the animation frames during heavy hydration.
    const fallbackTimer = setTimeout(() => {
      setIsLoading(false);
      document.body.style.overflow = "auto";
    }, 2500);

    let startTimestamp: number | null = null;
    const duration = 2000; // 2 seconds
    let animationFrameId: number;

    const step = (timestamp: number) => {
      if (!startTimestamp) startTimestamp = timestamp;
      const elapsed = timestamp - startTimestamp;
      
      const rawProgress = Math.min(elapsed / duration, 1);
      const easeOutQuart = 1 - Math.pow(1 - rawProgress, 4);
      setProgress(Math.min(Math.round(easeOutQuart * 100), 100));

      if (elapsed < duration) {
        animationFrameId = requestAnimationFrame(step);
      } else {
        setTimeout(() => {
          setIsLoading(false);
          document.body.style.overflow = "auto";
        }, 300); // Very short pause at 100%
      }
    };

    animationFrameId = requestAnimationFrame(step);

    return () => {
      clearTimeout(fallbackTimer);
      cancelAnimationFrame(animationFrameId);
      document.body.style.overflow = "auto";
    };
  }, []);

  return (
    <AnimatePresence>
      {isLoading && (
        <motion.div
          key="loader"
          className="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-[#050816] text-white"
          initial={{ opacity: 1 }}
          exit={{ opacity: 0, scale: 1.05 }}
          transition={{ duration: 0.8, ease: [0.76, 0, 0.24, 1] }}
        >
          {/* Central Logo & Counter */}
          <div className="relative z-10 flex flex-col items-center justify-center space-y-8">
            <motion.div
              initial={{ opacity: 1, scale: 1 }}
              animate={{ scale: [1, 1.05, 1] }}
              transition={{ duration: 2, ease: "easeInOut", repeat: Infinity }}
              className="w-20 h-20 md:w-24 md:h-24 rounded-full border border-white/10 flex items-center justify-center relative overflow-hidden"
            >
              {/* Background glow that fills up */}
              <motion.div 
                className="absolute bottom-0 left-0 right-0 bg-primary/20 backdrop-blur-md"
                style={{ height: `${progress}%` }}
              />
              <span className="font-display font-bold text-3xl md:text-4xl tracking-tight text-white relative z-10">
                FN
              </span>
            </motion.div>

            <div className="flex flex-col items-center gap-2 animate-pulse">
              <span className="font-mono text-sm tracking-[0.3em] text-muted-foreground uppercase">
                Loading
              </span>
              <span className="font-display text-4xl md:text-5xl font-light text-foreground/90">
                {progress}%
              </span>
            </div>
          </div>

          {/* Bottom Progress Bar */}
          <div className="absolute bottom-0 left-0 w-full h-1 bg-white/5">
            <motion.div 
              className="h-full bg-linear-to-r from-primary via-secondary to-primary"
              style={{ width: `${progress}%` }}
              animate={{
                backgroundPosition: ["0% 50%", "100% 50%"]
              }}
              transition={{ duration: 2, ease: "linear", repeat: Infinity }}
            />
          </div>
        </motion.div>
      )}
    </AnimatePresence>
  );
};
