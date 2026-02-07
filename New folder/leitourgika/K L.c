#include <stdio.h>          /* printf()                 */
#include <stdlib.h>         /* exit(), malloc(), free() */
#include <sys/types.h>      /* key_t, sem_t, pid_t      */
#include <sys/shm.h>        /* shmat(), IPC_RMID        */
#include <errno.h>          /* errno, ECHILD            */
#include <semaphore.h>      /* sem_open(), sem_destroy(), sem_wait().. */
#include <fcntl.h>          /* O_CREAT, O_EXEC          */
#include <unistd.h>
#include <stdbool.h>

typedef sem_t Semaphore; 

Semaphore *synch1;
Semaphore *synch2;
Semaphore *synch3;
Semaphore *synch4;
Semaphore *synch5;

void print_num(int a , int b)
{
	for( ; a <= b ; a++)
	{
		printf("%d\n",a) ;
	}
}

int main ()
{
	int L ;
	int *K  ;
    	int  i;                        
    	pid_t pid[5];                   
	key_t shmkey ;
	int shmid ;
	
	shmkey = ftok ("/dev/null", 5);       
    	shmid = shmget (shmkey, sizeof (int), 0644 | IPC_CREAT);
	
	if (shmid < 0)                           
    {
        perror ("shmget\n");
        exit (1);
    }
	K = (int * ) shmat (shmid , NULL, 0) ;
	*K = 1 ;
    
    system("clear"); 

    synch1 = sem_open ("Sem1", O_CREAT, 0644, 0); 
    synch2 = sem_open ("Sem2", O_CREAT, 0644, 0);     
    synch3 = sem_open ("Sem3", O_CREAT, 0644, 0);
    synch4 = sem_open ("Sem4", O_CREAT, 0644, 0);
    synch5 = sem_open ("Sem5", O_CREAT, 0644, 1);

    for (i=0; i < 5; i++)
    {
        pid[i] = fork ();

        if (pid[i] == 0) 
		{
           break;
        }
    }

    
    if (pid[0] == 0)
    {
    	sem_wait(synch5);
    	while( true ) 
    	{
		L = *K ;
    		*K += 11 ;
    		print_num(L , L + 10) ;
		printf("PROCCESS 1\n");
    		if( pid[(*K) % 10 -1] )
    		{
    			i=2 ;
			sleep(10);
    			sem_post(synch4) ;
			sleep(10);
			sem_wait(synch5);
		}
	}
   }
   else if (pid[0] != 0 && pid[1] == 0)
   {
       	sem_wait(synch4);
    	while( true )  
    	{
    		int L = *K ;
    		*K += 11 ;
    		print_num(L , L + 10) ;
		printf("PROCCESS 2\n");
    		if(pid[(*K) / 10 ])
    		{
    			i++ ;
			sleep(10);
    			sem_post(synch3) ;
			sleep(10) ;
			sem_wait(synch4) ;
			}
		}
   }
   else if (pid[0] != 0 && pid[1] != 0 && pid[2] == 0)
   {
   	   sem_wait(synch3);
    	while( true )  
    	{
    		int L = *K ;
    		*K += 11 ;
    		print_num(L , L + 10) ;
		printf("PROCCESS 3\n");
    		if(pid[(*K) / 10 ])
    		{
    			i++ ;
			sleep(10);
    			sem_post(synch2) ;
			sleep(10) ;
			sem_wait(synch3);
			}
		}
   }
   else if (pid[0] != 0 && pid[1] != 0 && pid[2] != 0 && pid[3] == 0)
   {
   	sem_wait(synch2);
    	while( true )  
    	{
    		int L = *K ;
    		*K += 11 ;
    		print_num(L , L + 10) ;
		printf("PROCCESS 4\n");
    		if( 1==1 ) //pid[4] < 0 ( error ) allios buggare gia auto 1==1 
    		{
    			i++ ;
			sleep(10);
    			sem_post(synch1) ;
			sleep(10) ;
			sem_wait(synch2);
			}
		}
   }
   else if (pid[0] != 0 && pid[1] != 0 && pid[2] != 0 && pid[3] != 0 && pid[4] == 0)
   {
   	sem_wait(synch1);
    	while( true )  
    	{
    		int L = *K ;
    		*K += 11 ;
    		print_num(L , L + 10) ;
		printf("TO TELEUTAO \n");
		sleep(10);
		sem_wait(synch1);
		sleep(100);
    		if(pid[(*K) / 10 ])
    		{
    			i++ ;
			sleep(10);
    			//O EPOMENOS UP
			}
		}
   }
   else
   {
		for (i = 0; i < 5; i++)
		{

        
        	sem_unlink ("Sem1");   
        	sem_close(synch1);  
        	sem_unlink ("Sem2");   
        	sem_close(synch2);  
        	sem_unlink ("Sem3");   
        	sem_close(synch3);
		sem_unlink ("Sem4");
		sem_close(synch4) ;
		sem_unlink ("Sem5");
		sem_close(synch5) ; 
   		}
	}


    exit (0);
}


