#include <stdio.h>          /* printf()                 */
#include <stdlib.h>         /* exit(), malloc(), free() */
#include <sys/types.h>      /* key_t, sem_t, pid_t      */
#include <sys/shm.h>        /* shmat(), IPC_RMID        */
#include <errno.h>          /* errno, ECHILD            */
#include <semaphore.h>      /* sem_open(), sem_destroy(), sem_wait().. */
#include <fcntl.h>          /* O_CREAT, O_EXEC          */
#include <unistd.h>
#include <stdbool.h>

typedef sem_t Semaphore ; 

Semaphore *synch1 ;
Semaphore *synch2 ;


int main ()
{
    int   i ;                        
    pid_t pid[2] ;                   
    
	system("clear") ;


    synch1 = sem_open ("Sem1", O_CREAT|O_EXCL, 0644, 0) ; 
    synch2 = sem_open ("Sem2", O_CREAT|O_EXCL, 0644, 1) ;


    for (i=0; i<2; i++)
    {
        pid[i] = fork () ;

        if (pid[i] == 0) 
	{
           break ;
        }
    }


    /* P */
    if (pid[0] == 0)
    {
    	sem_wait(synch2) ;
    	while( true ) 
    	{
		
    		printf("E1\n") ; 
    		printf("E5\n") ;
    		printf("E8\n") ;
    		sem_post(synch1) ;
    		sleep(2) ;
    		sem_wait(synch2) ; 
    		printf("E9\n") ;
    		printf("E7\n") ;
    		sem_post(synch1) ;
    		sleep(2) ;
    		sem_wait(synch2) ;	
		}
   }
   /* Q */
   else if (pid[0] != 0 && pid[1] == 0)
   {
       	sem_wait(synch1) ;
    	while( true ) 
    	{
    		printf("E2\n") ;
			printf("E3\n") ;
    		printf("E6\n") ;
    		sem_post(synch2) ;
    		sleep(2) ;
			sem_wait(synch1) ;
			printf("E4\n") ;
			sem_wait(synch1) ;
			sleep(2) ;
		}
   }
   else
   {
		for (i = 0; i < 2; i++)
		{
        	sem_unlink ("Sem1");   
        	sem_close(synch1);  
        	sem_unlink ("Sem2");   
        	sem_close(synch2);
   		}
	}


    exit(0);
}


