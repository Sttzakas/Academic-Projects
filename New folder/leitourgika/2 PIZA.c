#include <stdio.h>          /* printf()                 */
#include <stdlib.h>         /* exit(), malloc(), free() */
#include <sys/types.h>      /* key_t, sem_t, pid_t      */
#include <semaphore.h>      /* sem_open(), sem_destroy(), sem_wait().. */
#include <fcntl.h>          /* O_CREAT, O_EXEC          */
#include <stdbool.h>

typedef sem_t Semaphore ; 

Semaphore *synch1 ;
Semaphore *synch2 ;
Semaphore *synch3 ;


int main ()
{
    int   i ;                        
    pid_t pid[3] ;                   
    system("clear") ;

	setvbuf(stdout,NULL,_IONBF,0) ; //XORIS AYTO H PRINTF DE TYPONAI !

    synch1 = sem_open ("Sem1", O_CREAT|O_EXCL, 0644, 0) ; 
    synch2 = sem_open ("Sem2", O_CREAT|O_EXCL, 0644, 0) ;     
    synch3 = sem_open ("Sem3", O_CREAT|O_EXCL, 0644, 1) ;


    for (i=0; i<3; i++)
    {
        pid[i] = fork () ;

        if (pid[i] == 0) 
	{
           break ;
        }
    }


    /* 1st child */
    if (pid[0] == 0)
    {
    	sem_wait(synch3) ;
    	while( true ) 
    	{
		sleep(2) ; 
    		printf("P") ;
    		printf("I") ;
    		sem_post(synch2) ;
    		sem_post(synch2) ;
		sem_wait(synch3) ;
	}
   }
   /* 2nd child */
   else if (pid[0] != 0 && pid[1] == 0)
   {
       	sem_wait(synch2) ;
       	int c = 0 ;
    	while( true )
    	{
		sleep(2) ; 
    		printf("Z") ;
		c++ ;
    		if( c == 2)
    		{
    			c = 0 ;
    			sem_post(synch1) ;
			sem_wait(synch2) ;
			sem_wait(synch2) ;
		}
	}
   }
   /* 3rd child */
   else if (pid[0] != 0 && pid[1] != 0 && pid[2] == 0)
   {
   	   sem_wait(synch1);
    	while( true ) 
    	{
		sleep(2) ; 
    		printf("A") ;
    		sem_post(synch3) ;
		sem_wait(synch1) ;		
	}
   }
   else
   {
	for (i = 0; i < 3; i++)
	{
        	sem_unlink ("Sem1");   
        	sem_close(synch1);  
        	sem_unlink ("Sem2");   
        	sem_close(synch2);  
        	sem_unlink ("Sem3");   
        	sem_close(synch3);
   	}
	}


    exit(0);
}


