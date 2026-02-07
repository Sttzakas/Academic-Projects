/*

Askisi 3
Tzakas Stylianos, AM:1054294
Pepa Valter, AM:1054407


*/


#include <avr/io.h>
#include <avr/interrupt.h>
#include <util/delay.h>

int interr = 0 ; 
int direction = 0 ; //1 - DEXIA , 2 - ARISTERA
int counter = 0 ; //counter gia tin allagi frequency stin kateythinsi
int sw = 0 ; //GIA ELEGXO PATIMATOS SWITCH 2i fora

ISR(TCA0_OVF_vect)
{
	int intflags = TCA0.SINGLE.INTFLAGS ;
	TCA0.SINGLE.INTFLAGS = intflags ;
	
	if(direction == 0) //PARALILLA
	{
		PORTD.OUT |= PIN0_bm ;
		PORTD.OUT |= PIN1_bm ;
	}
	else if(direction == 1) //DEXIA
	{
		PORTD.OUT |= PIN0_bm ;
		if(counter == 0)
		{
			counter++ ;
		}
		else if(counter==1)
		{
			PORTD.OUT |= PIN1_bm ;
			counter = 0 ;
		}
		else
		{
			
		}
	}
	else if(direction == 2) //ARISTERA
	{
		PORTD.OUT |= PIN1_bm ;
		if(counter == 0)
		{
			counter++ ;
		}
		else if(counter==1)
		{
			PORTD.OUT |= PIN0_bm ;
			counter = 0 ;
		}
		else
		{
			
		}
	}
	else
	{
		
	}
	_delay_ms(2) ;
}

ISR(TCA0_CMP0_vect) 
{
	int intflags = TCA0.SINGLE.INTFLAGS ;
	TCA0.SINGLE.INTFLAGS = intflags ;
	
	PORTD.OUTCLR |= PIN0_bm ;
	PORTD.OUTCLR |= PIN1_bm ;
	
	if(direction == 3) //ANAMONI GIA SWITCH 
	{
		PORTD.OUT |= PIN2_bm ;
	}
	_delay_ms(2) ;
}

ISR(ADC0_WCOMP_vect)
{
	int intflags = ADC0.INTFLAGS ;
	ADC0.INTFLAGS = intflags ;
	
	
}

ISR(PORTF_PORT_vect)
{
	
	
	if(PORTF.INTFLAGS == 32) //DEXIA
	{
		if(sw == 32 || sw == 0)
		{
			direction = 1 ;
			sw = 32 ;
			interr++ ;
		}
	}
	else if(PORTF.INTFLAGS == 64) //ARISTERA
	{
		
		if(sw == 64 || sw == 0)
		{
			direction = 2 ;
			sw = 64 ;
			interr++ ;
		}
		
	}
	else
	{
		
	}
	
	int intflags = PORTF.INTFLAGS ;
	PORTF.INTFLAGS = intflags ;
	
}


void run()
{
	
	
	TCA0.SINGLE.CTRLA=TCA_SINGLE_CLKSEL_DIV1024_gc ;
	TCA0.SINGLE.PER = 63 ;
	TCA0.SINGLE.CMP0 = 31 ;
	TCA0.SINGLE.CTRLB |= TCA_SINGLE_WGMODE_SINGLESLOPE_gc ;
	TCA0.SINGLE.INTCTRL = TCA_SINGLE_OVF_bm ;
	
	TCA0.SINGLE.INTCTRL |= TCA_SINGLE_CMP0_bm ;
	TCA0.SINGLE.CTRLA |= TCA_SINGLE_ENABLE_bm ;
	
	ADC0.CTRLA |= ADC_RESSEL_10BIT_gc ;
	ADC0.CTRLA |= ADC_FREERUN_bm ;
	ADC0.CTRLA |= ADC_ENABLE_bm ;
	ADC0.MUXPOS |= ADC_DBGRUN_bm ;
	ADC0.WINLT |= 10 ;
	ADC0.INTCTRL |= ADC_WCMP_bm ;
	ADC0.CTRLE |= ADC_WINCM0_bm ;
	
	sei();
	ADC0.COMMAND |= ADC_STCONV_bm ;
	while (1)
	{
		if(ADC0.INTFLAGS == 1)
		{
			break ;
		}
		
		
	}
	cli() ;
	
	PORTD.OUTCLR |= PIN0_bm ;
	PORTD.OUTCLR |= PIN1_bm ;
	PORTD.OUT |= PIN2_bm ;
	direction = 3 ;
	_delay_ms(2) ;

	PORTF.PIN5CTRL |= PORT_PULLUPEN_bm | PORT_ISC_BOTHEDGES_gc ;
	PORTF.PIN6CTRL |= PORT_PULLUPEN_bm | PORT_ISC_BOTHEDGES_gc ;
	sei() ;
	
	while(interr == 0 || interr==1) //ANAMONI SWITCH
	{
		
	}
	cli() ;
	
}

int main()
{
   PORTD.DIR |= PIN0_bm ;
   PORTD.OUT |= PIN0_bm ;
   PORTD.DIR |= PIN1_bm ;
   PORTD.OUT |= PIN1_bm ;
   PORTD.DIR |= PIN2_bm ;
   PORTD.OUT |= PIN2_bm ;
   
   
	while(1)
	{
		run() ;
		//RE-INIT
		interr = 0 ;
		direction = 0 ;
		sw = 0 ;
		counter = 0 ;	
		//Gia epanekinisi oste na trexei sosta prepei na rithmistei se auto to simeio o ADC (INTFLAGS , RESULT)
	}
	
	
	
}

